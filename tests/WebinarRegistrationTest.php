<?php

namespace MeetHourApp\Tests;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;
use MeetHourApp\Client\MeetHourClient;
use MeetHourApp\Client\Upload;
use MeetHourApp\Exceptions\MeetHourApiException;
use MeetHourApp\Exceptions\MeetHourException;
use MeetHourApp\Exceptions\MeetHourValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

/**
 * Webinar registration, registrants, payments and participants (portal PRs #1576 and #1581).
 */
final class WebinarRegistrationTest extends TestCase
{
    /** @var array<int, array{request: RequestInterface}> */
    private $history = [];

    /** @param array<int, mixed> $responses */
    private function client(array $responses, array $options = []): MeetHourClient
    {
        $this->history = [];
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($this->history));

        return new MeetHourClient($options + ['access_token' => 'tok', 'http_client' => new Client(['handler' => $stack])]);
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

    /**
     * The form fields of a multipart request, by name (file parts as ['filename' => ..., 'contents' => ...]).
     *
     * @return array<string, mixed>
     */
    private function multipart(int $i = 0): array
    {
        $request = $this->request($i);
        $this->assertMatchesRegularExpression('/^multipart\/form-data; boundary=/', $request->getHeaderLine('Content-Type'));
        preg_match('/boundary=(.+)$/', $request->getHeaderLine('Content-Type'), $m);
        $fields = [];
        foreach (explode('--' . $m[1], (string) $request->getBody()) as $chunk) {
            if (!preg_match('/name="([^"]+)"(?:; filename="([^"]+)")?.*?\r\n\r\n(.*)\r\n$/s', $chunk, $p)) {
                continue;
            }
            $fields[$p[1]] = $p[2] !== '' ? ['filename' => $p[2], 'contents' => $p[3]] : $p[3];
        }

        return $fields;
    }

    private function path(int $i = 0): string
    {
        return $this->request($i)->getUri()->getPath();
    }

    /** @return array<string, array{0: string, 1: string, 2: array<string, mixed>}> */
    public static function jsonEndpoints(): array
    {
        return [
            'viewRegistration' => ['viewRegistration', 'webinar/registration/view', ['meeting_id' => 'M1']],
            'updateRegistration' => ['updateRegistration', 'webinar/registration/update', ['meeting_id' => 'M1', 'mode' => 'page', 'capacity' => 100]],
            'viewRegistrant' => ['viewRegistrant', 'webinar/registrants/view', ['room' => 'R1', 'email' => 'a@example.com']],
            'deleteRegistrants' => ['deleteRegistrants', 'webinar/registrants/delete', ['meeting_id' => 'M1', 'registrant_ids' => [4, 5]]],
            'resendRegistrantEmail' => ['resendRegistrantEmail', 'webinar/registrants/resend', ['meeting_id' => 'M1', 'registrant_id' => 4]],
            'importRegistrants' => ['importRegistrants', 'webinar/registrants/import', ['meeting_id' => 'M1', 'registrants' => [['name' => 'Anna', 'email' => 'anna@example.com']], 'contact_group_id' => 9]],
            'listWebinarPayments' => ['listWebinarPayments', 'webinar/payments/list', ['meeting_id' => 'M1']],
            'listParticipants' => ['listParticipants', 'webinar/participants/list', ['meeting_id' => 'M1']],
            'addParticipant' => ['addParticipant', 'webinar/participants/add', ['meeting_id' => 'M1', 'name' => 'Raj', 'role' => 'panelist', 'email' => 'raj@example.com', 'initial_destination' => 'backstage', 'notify' => false]],
            'updateParticipant' => ['updateParticipant', 'webinar/participants/update', ['meeting_id' => 'M1', 'participant_id' => 7, 'role' => 'presenter']],
            'removeParticipant' => ['removeParticipant', 'webinar/participants/remove', ['meeting_id' => 'M1', 'email' => 'raj@example.com', 'notify' => true]],
        ];
    }

    /**
     * @dataProvider jsonEndpoints
     * @param array<string, mixed> $params
     */
    #[DataProvider('jsonEndpoints')]
    public function testEndpointPostsJsonToItsPath(string $method, string $path, array $params): void
    {
        $client = $this->client([self::json(['success' => true])]);

        $result = $client->webinars->{$method}($params);

        $this->assertSame(['success' => true], $result);
        $this->assertSame('POST', $this->request()->getMethod());
        $this->assertSame('/api/v1.2/' . $path, $this->path());
        $this->assertSame('Bearer tok', $this->request()->getHeaderLine('Authorization'));
        $this->assertSame('application/json', $this->request()->getHeaderLine('Content-Type'));
        $this->assertSame($params, $this->body());
    }

    public function testScheduleWebinarSendsRegistrationAndNotify(): void
    {
        $client = $this->client([self::json(['success' => true, 'registration' => ['mode' => 'page']])]);
        $params = ['title' => 'Launch', 'startAt' => '2027-01-10 10:00', 'endAt' => '2027-01-10 11:00', 'timezone' => 'UTC',
            'registration' => ['mode' => 'page', 'capacity' => 50, 'questions' => [['label' => 'Company', 'type' => 'text', 'required' => true]]],
            'notify' => true];

        $result = $client->webinars->scheduleWebinar($params);

        $this->assertSame('page', $result['registration']['mode']);
        $this->assertSame($params, $this->body());
    }

    public function testUpdateRegistrationWithABannerIsMultipart(): void
    {
        $banner = tempnam(sys_get_temp_dir(), 'mh') . '.png';
        file_put_contents($banner, "\x89PNG-bytes");
        $client = $this->client([self::json(['success' => true, 'registration' => ['banner_url' => 'https://cdn.example/b.png']])]);

        try {
            $client->webinars->updateRegistration([
                'meeting_id' => 'M1',
                'mode' => 'page',
                'capacity' => 100,
                'show_seats_left' => true,
                'show_host' => false,
                'questions' => [['label' => 'Role', 'type' => 'select', 'required' => true, 'options' => ['Dev', 'PM']]],
                'fields' => ['phone' => 'optional'],
                'price' => null,
                'reminders' => [],
                'banner' => $banner,
            ]);
        } finally {
            unlink($banner);
        }

        $this->assertSame('/api/v1.2/webinar/registration/update', $this->path());
        $fields = $this->multipart();
        $this->assertSame('M1', $fields['meeting_id']);
        $this->assertSame('100', $fields['capacity']);
        $this->assertSame('1', $fields['show_seats_left']);
        $this->assertSame('0', $fields['show_host']);
        $this->assertSame('Role', $fields['questions[0][label]']);
        $this->assertSame('1', $fields['questions[0][required]']);
        $this->assertSame('PM', $fields['questions[0][options][1]']);
        $this->assertSame('optional', $fields['fields[phone]']);
        $this->assertSame('', $fields['price'], 'null is sent empty: the API reads it as null (free)');
        $this->assertSame('', $fields['reminders'], 'an empty list is sent empty: the API reads it as no reminders');
        $this->assertSame(basename($banner), $fields['banner']['filename']);
        $this->assertSame("\x89PNG-bytes", $fields['banner']['contents']);
    }

    public function testUpdateRegistrationWithoutAFileStaysJson(): void
    {
        $client = $this->client([self::json(['success' => true])]);

        $client->webinars->updateRegistration(['meeting_id' => 'M1', 'remove_banner' => true, 'banner' => null]);

        $this->assertSame('application/json', $this->request()->getHeaderLine('Content-Type'));
        $this->assertSame(['meeting_id' => 'M1', 'remove_banner' => true, 'banner' => null], $this->body());
    }

    public function testUploadRegistrationMediaAcceptsAnUploadAndAStream(): void
    {
        $client = $this->client([
            self::json(['url' => 'https://cdn.example/p.jpg', 'kind' => 'photo']),
            self::json(['url' => 'https://cdn.example/v.mp4', 'kind' => 'video']),
        ]);

        $result = $client->webinars->uploadRegistrationMedia(['meeting_id' => 'M1', 'kind' => 'photo',
            'file' => Upload::fromContents('jpeg-bytes', 'speaker.jpg', 'image/jpeg')]);
        $client->uploadRegistrationMedia(['meeting_id' => 'M1', 'kind' => 'video', 'file' => Utils::streamFor('mp4-bytes')]);

        $this->assertSame('https://cdn.example/p.jpg', $result['url']);
        $first = $this->multipart(0);
        $this->assertSame('photo', $first['kind']);
        $this->assertSame(['filename' => 'speaker.jpg', 'contents' => 'jpeg-bytes'], $first['file']);
        $this->assertStringContainsString('Content-Type: image/jpeg', (string) $this->request(0)->getBody());
        $this->assertSame(['filename' => 'file', 'contents' => 'mp4-bytes'], $this->multipart(1)['file']);
    }

    public function testUploadRegistrationMediaNeedsKindAndFile(): void
    {
        $client = $this->client([]);

        try {
            $client->webinars->uploadRegistrationMedia(['meeting_id' => 'M1']);
            $this->fail('Expected a validation exception');
        } catch (MeetHourValidationException $e) {
            $this->assertSame(['kind', 'file'], $e->getMissingFields());
        }
    }

    public function testAFileFieldRejectsAMissingPath(): void
    {
        $client = $this->client([]);

        $this->expectException(MeetHourException::class);
        $this->expectExceptionMessage('Cannot read the file');
        $client->webinars->uploadRegistrationMedia(['meeting_id' => 'M1', 'kind' => 'image', 'file' => '/no/such/file.png']);
    }

    public function testTheFileIsSentAgainAfterATokenRefresh(): void
    {
        $client = $this->client([
            self::json(['message' => 'Unauthenticated.'], 401),
            self::json(['access_token' => 'tok-2', 'refresh_token' => 'ref-2']),
            self::json(['url' => 'https://cdn.example/i.png', 'kind' => 'image']),
        ], ['refresh_token' => 'ref-1', 'client_id' => 'cid', 'client_secret' => 'secret']);
        $stream = fopen('php://temp', 'r+');
        fwrite($stream, 'png-bytes');
        rewind($stream);

        $client->webinars->uploadRegistrationMedia(['meeting_id' => 'M1', 'kind' => 'image', 'file' => $stream]);

        $this->assertSame('Bearer tok-2', $this->request(2)->getHeaderLine('Authorization'));
        $this->assertSame('png-bytes', $this->multipart(2)['file']['contents']);
    }

    public function testExportRegistrantsReturnsTheCsvText(): void
    {
        $csv = "Name,Email,Registered at\r\nAnna Lee,anna@example.com,2027-01-02 10:00\r\n";
        $client = $this->client([
            new Response(200, ['Content-Type' => 'text/csv; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="registrants.csv"'], $csv),
            new Response(200, ['Content-Type' => 'text/csv'], $csv),
        ]);

        $this->assertSame($csv, $client->webinars->exportRegistrants(['meeting_id' => 'M1']));
        $this->assertSame($csv, $client->exportRegistrants(['meeting_id' => 'M1']));
        $this->assertSame('/api/v1.2/webinar/registrants/export', $this->path());
        $this->assertStringContainsString('text/csv', $this->request()->getHeaderLine('Accept'));
    }

    public function testExportRegistrantsErrorsAreApiExceptions(): void
    {
        $client = $this->client([
            self::json(['success' => false, 'message' => 'Webinar not found.'], 404),
            self::json(['success' => false, 'message' => 'Your plan does not include webinars.']),
        ]);

        try {
            $client->webinars->exportRegistrants(['meeting_id' => 'nope']);
            $this->fail('Expected an API exception');
        } catch (MeetHourApiException $e) {
            $this->assertSame(404, $e->getStatus());
            $this->assertSame('Webinar not found.', $e->getMessage());
        }
        $this->expectException(MeetHourApiException::class);
        $this->expectExceptionMessage('Your plan does not include webinars.');
        $client->webinars->exportRegistrants(['meeting_id' => 'M1']);
    }

    public function testCallAndCallTextKeepTheirTypes(): void
    {
        $client = $this->client([]);

        try {
            $client->call('exportRegistrants', ['meeting_id' => 'M1']);
            $this->fail('call() on a text endpoint should throw');
        } catch (MeetHourException $e) {
            $this->assertStringContainsString('callText()', $e->getMessage());
        }
        $this->expectException(MeetHourException::class);
        $this->expectExceptionMessage('call()');
        $client->callText('listParticipants', ['meeting_id' => 'M1']);
    }

    public function testAddParticipantNeedsNameAndRole(): void
    {
        $client = $this->client([]);

        try {
            $client->webinars->addParticipant(['meeting_id' => 'M1', 'email' => 'x@example.com']);
            $this->fail('Expected a validation exception');
        } catch (MeetHourValidationException $e) {
            $this->assertSame(['name', 'role'], $e->getMissingFields());
        }
    }

    public function testParticipantsNotDeployedYetIsA404ApiException(): void
    {
        $client = $this->client([new Response(404, ['Content-Type' => 'text/html'], '<html>Not Found</html>')]);

        try {
            $client->webinars->listParticipants(['meeting_id' => 'M1']);
            $this->fail('Expected an API exception');
        } catch (MeetHourApiException $e) {
            $this->assertSame(404, $e->getStatus());
        }
    }
}
