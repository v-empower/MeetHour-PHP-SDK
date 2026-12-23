<?php

namespace MeetHourApp\Tests;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use MeetHourApp\Client\MeetHourClient;
use MeetHourApp\Exceptions\MeetHourApiException;
use MeetHourApp\Exceptions\MeetHourNetworkException;
use MeetHourApp\Exceptions\MeetHourValidationException;
use MeetHourApp\Types\ScheduleMeeting;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

final class MeetHourClientTest extends TestCase
{
    /** @var array<int, array{request: RequestInterface}> */
    private $history = [];

    /**
     * @param array<int, mixed> $responses
     * @param array<string, mixed> $options
     */
    private function client(array $responses, array $options = []): MeetHourClient
    {
        $this->history = [];
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($this->history));

        return new MeetHourClient($options + ['http_client' => new Client(['handler' => $stack])]);
    }

    private static function json(array $body, int $status = 200): Response
    {
        return new Response($status, ['Content-Type' => 'application/json'], json_encode($body));
    }

    private function request(int $i = 0): RequestInterface
    {
        return $this->history[$i]['request'];
    }

    /** @return array<string, mixed> */
    private function body(int $i = 0): array
    {
        return json_decode((string) $this->request($i)->getBody(), true);
    }

    public function testLoginSendsPasswordGrantAndKeepsTheTokens(): void
    {
        $client = $this->client([self::json(['access_token' => 'tok-1', 'refresh_token' => 'ref-1', 'expires_in' => 3600])],
            ['client_id' => 'cid', 'client_secret' => 'secret']);

        $result = $client->login(['username' => 'a@example.com', 'password' => 'pw']);

        $this->assertSame('tok-1', $result['access_token']);
        $this->assertSame('tok-1', $client->getAccessToken());
        $this->assertSame('ref-1', $client->getRefreshToken());
        $this->assertSame('https://api.meethour.io/oauth/token', (string) $this->request()->getUri());
        $this->assertSame(['username' => 'a@example.com', 'password' => 'pw', 'client_id' => 'cid', 'client_secret' => 'secret', 'grant_type' => 'password'], $this->body());
        $this->assertFalse($this->request()->hasHeader('Authorization'));
    }

    public function testVersionedEndpointUsesBaseUrlVersionAndBearerToken(): void
    {
        $client = $this->client([self::json(['success' => true, 'data' => []])],
            ['base_url' => 'https://staging.example.test/', 'api_version' => 'v1.2', 'access_token' => 'tok']);

        $client->meetings->upcomingMeetings(['limit' => 10]);

        $request = $this->request();
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('https://staging.example.test/api/v1.2/meeting/upcomingmeetings', (string) $request->getUri());
        $this->assertSame('Bearer tok', $request->getHeaderLine('Authorization'));
        $this->assertSame('application/json', $request->getHeaderLine('Accept'));
        $this->assertStringStartsWith('meethour-php-sdk/', $request->getHeaderLine('User-Agent'));
        $this->assertSame(['limit' => 10], $this->body());
    }

    public function testEmptyBodyIsSentAsAJsonObject(): void
    {
        $client = $this->client([self::json(['success' => true])], ['access_token' => 'tok']);
        $client->utility->getTimezones();
        $this->assertSame('{}', (string) $this->request()->getBody());
    }

    public function testV13AnalyticsIsNotPrefixedWithTheClientVersion(): void
    {
        $client = $this->client([self::json(['success' => true])], ['access_token' => 'tok']);
        $client->analytics->meetingAnalyticsV13(['meeting_id' => 'MH123']);
        $this->assertSame('https://api.meethour.io/api/v1.3/customer/meeting_analytics', (string) $this->request()->getUri());
    }

    public function testForgotPasswordUsesTheTopLevelRoute(): void
    {
        $client = $this->client([self::json(['success' => true])], ['client_id' => 'cid', 'client_secret' => 's']);
        $client->auth->forgotPassword(['email' => 'a@example.com']);
        $this->assertSame('https://api.meethour.io/api/v1.2/forgotpassword', (string) $this->request()->getUri());
        $this->assertSame('cid', $this->body()['client_id']);
    }

    public function testGetEndpointSendsParamsAsQuery(): void
    {
        $client = $this->client([self::json(['success' => true])], ['access_token' => 'tok']);
        $client->account->getUserDetailsFromToken(['x' => '1']);
        $this->assertSame('GET', $this->request()->getMethod());
        $this->assertSame('x=1', $this->request()->getUri()->getQuery());
    }

    public function testFlatMethodsOnTheClientReachEveryEndpoint(): void
    {
        $client = $this->client([self::json(['success' => true, 'meeting_id' => 'MH1'])], ['access_token' => 'tok']);
        $result = $client->cancelMeeting(['meeting_id' => 'MH1']);
        $this->assertSame('MH1', $result['meeting_id']);
        $this->assertSame('https://api.meethour.io/api/v1.2/meeting/cancelmeeting', (string) $this->request()->getUri());
    }

    public function testUnknownFlatMethodThrows(): void
    {
        $this->expectException(\BadMethodCallException::class);
        (new MeetHourClient())->noSuchEndpoint();
    }

    public function testRequestObjectsWithPrepareAreAccepted(): void
    {
        $client = $this->client([self::json(['success' => true])], ['access_token' => 'tok']);
        $meeting = new ScheduleMeeting('Weekly sync', '123456', '10:00', 'AM', '25-12-2026', 'UTC');
        $meeting->extra = ['send_calendar_invite' => 1];
        $meeting->is_recurring = 1;
        $meeting->recurring_type = 'weekly';
        $meeting->weeklyWeekDays = [1, 3];
        $meeting->share_audio = 0;

        $client->meetings->scheduleMeeting($meeting);

        $body = $this->body();
        $this->assertSame('Weekly sync', $body['meeting_name']);
        $this->assertSame(1, $body['duration_hr']);
        $this->assertSame(0, $body['duration_min']);
        $this->assertArrayNotHasKey('enable_visitors_mode', $body);
        $this->assertSame(1, $body['send_calendar_invite']);
        $this->assertSame([1, 3], $body['weeklyWeekDays']);
        $this->assertSame(0, $body['share_audio']);
        $this->assertArrayNotHasKey('presentation_mode', $body, 'unset options are left out, so the API keeps its default');
    }

    public function testMissingRequiredFieldsAreReportedBeforeSending(): void
    {
        $client = $this->client([], ['access_token' => 'tok']);
        try {
            $client->meetings->viewMeeting([]);
            $this->fail('No exception');
        } catch (MeetHourValidationException $e) {
            $this->assertSame(['meeting_id'], $e->getMissingFields());
            $this->assertSame([], $this->history);
        }
    }

    public function testArchiveMeetingWithOnlyMeetingIdIsSent(): void
    {
        $client = $this->client([self::json(['success' => true])], ['access_token' => 'tok']);

        $client->meetings->archiveMeeting(['meeting_id' => 'MH123']);

        $this->assertCount(1, $this->history);
        $this->assertSame('https://api.meethour.io/api/v1.2/meeting/archivemeeting', (string) $this->request()->getUri());
        $this->assertSame(['meeting_id' => 'MH123'], $this->body());
    }

    public function testHttpErrorBecomesApiException(): void
    {
        $client = $this->client([self::json(['success' => false, 'code' => 422, 'message' => 'The passcode must be at least 6 characters.', 'errors' => ['passcode' => ['too short']]], 422)], ['access_token' => 'tok']);
        try {
            $client->meetings->viewMeeting(['meeting_id' => 'x']);
            $this->fail('No exception');
        } catch (MeetHourApiException $e) {
            $this->assertSame(422, $e->getStatus());
            $this->assertSame(422, $e->getApiCode());
            $this->assertSame('The passcode must be at least 6 characters.', $e->getMessage());
            $this->assertSame(['passcode' => ['too short']], $e->getErrors());
        }
    }

    public function testSuccessFalseWithHttp200IsAnError(): void
    {
        $client = $this->client([self::json(['success' => false, 'code' => 403, 'message' => 'Forbidden'])], ['access_token' => 'tok']);
        $this->expectException(MeetHourApiException::class);
        $this->expectExceptionMessage('Forbidden');
        $client->meetings->viewMeeting(['meeting_id' => 'x']);
    }

    public function testOauthErrorMessageIsUsed(): void
    {
        $client = $this->client([self::json(['error' => 'invalid_grant', 'error_description' => 'The user credentials were incorrect.'], 400)], ['client_id' => 'c', 'client_secret' => 's']);
        $this->expectExceptionMessage('The user credentials were incorrect.');
        $client->login(['username' => 'a', 'password' => 'b']);
    }

    public function testWrongCredentialsWithHttp200AreAnError(): void
    {
        $client = $this->client([self::json(['error' => 'invalid_grant', 'error_description' => 'The user credentials were incorrect.'])], ['client_id' => 'c', 'client_secret' => 's']);
        try {
            $client->login(['username' => 'a', 'password' => 'b']);
            $this->fail('No exception');
        } catch (MeetHourApiException $e) {
            $this->assertSame('The user credentials were incorrect.', $e->getMessage());
            $this->assertNull($client->getAccessToken());
        }
    }

    public function testTimezonesSendTheBearerToken(): void
    {
        $client = $this->client([self::json(['success' => true])], ['access_token' => 'tok']);
        $client->utility->getTimezones();
        $this->assertSame('Bearer tok', $this->request()->getHeaderLine('Authorization'));
    }

    public function testASingleContactIdIsSentAsAList(): void
    {
        $client = $this->client([self::json(['success' => true])], ['access_token' => 'tok']);
        $client->contacts->addContactsToGroup(['group_id' => 5, 'contact_id' => 42]);
        $this->assertSame([42], $this->body()['contact_id']);
    }

    public function testExpiredTokenIsRefreshedOnceAndTheCallRetried(): void
    {
        $client = $this->client([
            self::json(['message' => 'Unauthenticated.'], 401),
            self::json(['access_token' => 'tok-2', 'refresh_token' => 'ref-2']),
            self::json(['success' => true, 'data' => ['ok']]),
        ], ['access_token' => 'tok-1', 'refresh_token' => 'ref-1', 'client_id' => 'cid', 'client_secret' => 's']);

        $result = $client->contacts->listContacts();

        $this->assertSame(['ok'], $result['data']);
        $this->assertCount(3, $this->history);
        $this->assertSame('refresh_token', $this->body(1)['grant_type']);
        $this->assertSame('ref-1', $this->body(1)['refresh_token']);
        $this->assertSame('Bearer tok-2', $this->request(2)->getHeaderLine('Authorization'));
        $this->assertSame('ref-2', $client->getRefreshToken());
    }

    public function testUnauthorizedWithoutRefreshTokenIsThrown(): void
    {
        $client = $this->client([self::json(['message' => 'Unauthenticated.'], 401)], ['access_token' => 'tok']);
        $this->expectException(MeetHourApiException::class);
        $client->contacts->listContacts();
    }

    public function testNetworkFailureBecomesNetworkException(): void
    {
        $client = $this->client([new ConnectException('Connection refused', new Request('POST', 'x'))], ['access_token' => 'tok']);
        $this->expectException(MeetHourNetworkException::class);
        $client->contacts->listContacts();
    }

    public function testNonJsonResponseIsAnError(): void
    {
        $client = $this->client([new Response(502, [], '<html>Bad gateway</html>')], ['access_token' => 'tok']);
        try {
            $client->contacts->listContacts();
            $this->fail('No exception');
        } catch (MeetHourApiException $e) {
            $this->assertSame(502, $e->getStatus());
            $this->assertSame('<html>Bad gateway</html>', $e->getRawBody());
        }
    }

    public function testClientsDoNotShareState(): void
    {
        $a = new MeetHourClient(['base_url' => 'https://a.example.test', 'access_token' => 'a']);
        $b = new MeetHourClient(['base_url' => 'https://b.example.test']);
        $this->assertSame('https://a.example.test/api/v1.2/customer/contacts', $a->url('listContacts'));
        $this->assertSame('https://b.example.test/api/v1.2/customer/contacts', $b->url('listContacts'));
        $this->assertNull($b->getAccessToken());
    }
}
