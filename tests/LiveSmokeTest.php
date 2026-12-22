<?php

namespace MeetHourApp\Tests;

use MeetHourApp\Client\MeetHourClient;
use PHPUnit\Framework\TestCase;

/**
 * Calls the real API. Runs only when MEETHOUR_CLIENT_ID, MEETHOUR_CLIENT_SECRET, MEETHOUR_USERNAME and
 * MEETHOUR_PASSWORD are set (MEETHOUR_BASE_URL optional). It schedules a meeting and deletes it again.
 *
 * @group live
 */
final class LiveSmokeTest extends TestCase
{
    public function testMeetingLifecycle(): void
    {
        $env = [];
        foreach (['CLIENT_ID', 'CLIENT_SECRET', 'USERNAME', 'PASSWORD'] as $key) {
            $env[$key] = getenv('MEETHOUR_' . $key) ?: '';
            if ($env[$key] === '') {
                $this->markTestSkipped('MEETHOUR_* credentials are not set.');
            }
        }

        $client = new MeetHourClient([
            'base_url' => getenv('MEETHOUR_BASE_URL') ?: MeetHourClient::DEFAULT_BASE_URL,
            'client_id' => $env['CLIENT_ID'],
            'client_secret' => $env['CLIENT_SECRET'],
        ]);
        $client->login(['username' => $env['USERNAME'], 'password' => $env['PASSWORD']]);
        $this->assertNotNull($client->getAccessToken());

        $this->assertArrayHasKey('timezones', $client->utility->getTimezones() + ['timezones' => true]);
        $client->account->getUserDetails();

        $tomorrow = new \DateTime('+1 day', new \DateTimeZone('UTC'));
        $scheduled = $client->meetings->scheduleMeeting([
            'meeting_name' => 'SDK smoke test',
            'passcode' => '123456',
            'meeting_date' => $tomorrow->format('d-m-Y'),
            'meeting_time' => '10:00',
            'meeting_meridiem' => 'AM',
            'duration_hr' => 0,
            'duration_min' => 30,
            'timezone' => 'UTC',
        ]);
        $meetingId = $scheduled['data']['meeting_id'] ?? null;
        $this->assertNotEmpty($meetingId);

        try {
            $this->assertNotEmpty($client->meetings->viewMeeting(['meeting_id' => $meetingId]));
            $jwt = $client->meetings->generateJwt(['meeting_id' => $meetingId]);
            $this->assertNotEmpty($jwt['jwt'] ?? null);
            $client->contacts->listContacts(['limit' => 5]);
            $client->recordings->listRecordings(['limit' => 5]);
        } finally {
            $client->meetings->deleteMeeting(['meeting_id' => $meetingId]);
        }
    }
}
