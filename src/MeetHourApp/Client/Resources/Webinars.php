<?php

namespace MeetHourApp\Client\Resources;

/**
 * Webinars (Webinar plan): schedule, role tokens and registrants.
 *
 * Generated from spec/endpoints.json.
 */
final class Webinars extends AbstractResource
{
    /**
     * POST /api/{version}/webinar/schedule
     *
     * Required: startAt, endAt.
     * Optional: room, meeting_id, topic, title, agenda, passcode, timezone, options, people, setup,
     *   visitorsToggleMode, videoSource, videoUrl, videoSecureId, durationSec, loop, waitingText,
     *   waitingVideoUrl, breakText, breakVideoUrl.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function scheduleWebinar($params = [], array $headers = []): array
    {
        return $this->client->call('scheduleWebinar', $params, $headers);
    }

    /**
     * POST /api/{version}/webinar/view
     *
     * Required: room.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function viewWebinar($params = [], array $headers = []): array
    {
        return $this->client->call('viewWebinar', $params, $headers);
    }

    /**
     * POST /api/{version}/webinar/list
     *
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function listWebinars($params = [], array $headers = []): array
    {
        return $this->client->call('listWebinars', $params, $headers);
    }

    /**
     * POST /api/{version}/webinar/delete
     *
     * Required: room.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function deleteWebinar($params = [], array $headers = []): array
    {
        return $this->client->call('deleteWebinar', $params, $headers);
    }

    /**
     * POST /api/{version}/webinar/token
     *
     * Required: room.
     * Optional: role, name, email, user_id, initial_destination.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function webinarToken($params = [], array $headers = []): array
    {
        return $this->client->call('webinarToken', $params, $headers);
    }

    /**
     * POST /api/{version}/webinar/registrants/create
     *
     * Required: room, email, first_name.
     * Optional: last_name, phone, org, job_title, country, answers.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function createRegistrant($params = [], array $headers = []): array
    {
        return $this->client->call('createRegistrant', $params, $headers);
    }

    /**
     * POST /api/{version}/webinar/registrants/list
     *
     * Required: room.
     * Optional: search, limit, offset.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function listRegistrants($params = [], array $headers = []): array
    {
        return $this->client->call('listRegistrants', $params, $headers);
    }
}
