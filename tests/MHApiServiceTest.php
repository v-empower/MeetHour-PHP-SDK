<?php

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use MeetHourApp\Exceptions\MHApiException;
use MeetHourApp\Services\MHApiService;
use MeetHourApp\Types\Login;
use MeetHourApp\Types\ViewMeeting;
use PHPUnit\Framework\TestCase;

class MHApiServiceTest extends TestCase
{
    /** @var array */
    private $history = [];

    protected function tearDown(): void
    {
        MHApiService::setHttpHandler(null);
        MHApiService::setAccessToken(null);
        MHApiService::throwOnHttpErrors(false);
    }

    private function mock(array $responses): void
    {
        $this->history = [];
        $mock = new MockHandler($responses);
        $stack = \GuzzleHttp\HandlerStack::create($mock);
        $stack->push(Middleware::history($this->history));
        MHApiService::setHttpHandler($stack);
    }

    public function testSuccessReturnsDecodedBody(): void
    {
        $this->mock([new Response(200, [], '{"success":true,"meeting":{"meeting_id":"MH1"}}')]);
        $response = MHApiService::viewMeeting('token-1', new ViewMeeting('MH1'));
        $this->assertTrue($response->success);
        $this->assertSame('MH1', $response->meeting->meeting_id);
        $request = $this->history[0]['request'];
        $this->assertSame('Bearer token-1', $request->getHeaderLine('Authorization'));
        $this->assertSame('{"meeting_id":"MH1"}', (string) $request->getBody());
    }

    public function testHttpErrorReturnsErrorBodyAndPrintsNothing(): void
    {
        $this->mock([new Response(422, [], '{"success":false,"message":"Meeting not found"}')]);
        ob_start();
        $response = MHApiService::viewMeeting('token-1', new ViewMeeting('nope'));
        $output = ob_get_clean();
        $this->assertSame('', $output);
        $this->assertFalse($response->success);
        $this->assertSame('Meeting not found', $response->message);
    }

    public function testHttpErrorWithNonJsonBody(): void
    {
        $this->mock([new Response(502, [], '<html>Bad gateway</html>')]);
        $response = MHApiService::viewMeeting('token-1', new ViewMeeting('MH1'));
        $this->assertFalse($response->success);
        $this->assertSame(502, $response->status_code);
        $this->assertSame('<html>Bad gateway</html>', $response->body);
    }

    public function testHttpErrorThrowsWhenEnabled(): void
    {
        MHApiService::throwOnHttpErrors(true);
        $this->mock([new Response(401, [], '{"success":false,"message":"Unauthenticated."}')]);
        try {
            MHApiService::viewMeeting('bad', new ViewMeeting('MH1'));
            $this->fail('Expected MHApiException');
        } catch (MHApiException $e) {
            $this->assertSame(401, $e->getStatusCode());
            $this->assertSame('Unauthenticated.', $e->getResponseBody()->message);
            $this->assertStringContainsString('Unauthenticated.', $e->getMessage());
        }
    }

    public function testNetworkErrorThrows(): void
    {
        $this->mock([new ConnectException('Could not resolve host', new Request('POST', 'https://api.meethour.io'))]);
        ob_start();
        try {
            MHApiService::viewMeeting('token-1', new ViewMeeting('MH1'));
            $this->fail('Expected MHApiException');
        } catch (MHApiException $e) {
            $this->assertNull($e->getStatusCode());
            $this->assertStringContainsString('Could not resolve host', $e->getMessage());
        } finally {
            $this->assertSame('', ob_get_clean());
        }
    }

    public function testLoginSavesAccessTokenForLaterCalls(): void
    {
        $this->mock([
            new Response(200, [], '{"token_type":"Bearer","access_token":"saved-token","refresh_token":"r"}'),
            new Response(200, [], '{"success":true}'),
            new Response(200, [], '{"success":true}'),
        ]);
        $service = new MHApiService();
        $login = $service->login(new Login('id', 'secret', 'password', 'user@example.com', 'pw'));
        $this->assertSame('saved-token', $login->access_token);
        $this->assertSame('saved-token', MHApiService::getAccessToken());
        $this->assertFalse($this->history[0]['request']->hasHeader('Authorization'));

        MHApiService::viewMeeting('', new ViewMeeting('MH1'));
        $this->assertSame('Bearer saved-token', $this->history[1]['request']->getHeaderLine('Authorization'));

        MHApiService::viewMeeting('explicit', new ViewMeeting('MH1'));
        $this->assertSame('Bearer explicit', $this->history[2]['request']->getHeaderLine('Authorization'));
    }

    public function testFailedLoginKeepsPreviousToken(): void
    {
        MHApiService::setAccessToken('old-token');
        $this->mock([new Response(401, [], '{"error":"invalid_client","message":"Client authentication failed"}')]);
        $service = new MHApiService();
        $response = $service->login(new Login('id', 'bad', 'password', 'user@example.com', 'pw'));
        $this->assertSame('invalid_client', $response->error);
        $this->assertSame('old-token', MHApiService::getAccessToken());
    }
}
