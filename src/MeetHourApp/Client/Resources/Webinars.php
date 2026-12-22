<?php

namespace MeetHourApp\Client\Resources;

/**
 * Webinars (Webinar plan): schedule, role tokens, registration, registrants, payments and participants.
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
     *   waitingVideoUrl, breakText, breakVideoUrl, registration, notify.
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

    /**
     * POST /api/{version}/webinar/registration/view
     *
     * Optional: room, meeting_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function viewRegistration($params = [], array $headers = []): array
    {
        return $this->client->call('viewRegistration', $params, $headers);
    }

    /**
     * POST /api/{version}/webinar/registration/update
     *
     * Optional: room, meeting_id, mode, open, external_url, capacity, closes_at, fields, questions,
     *   highlights, show_speakers, show_host, show_seats_left, landing, price, reminders,
     *   remove_banner, banner.
     * Files: banner (a path, a resource, a PSR-7 stream, an SplFileInfo or a
     *   \MeetHourApp\Client\Upload); sent as multipart/form-data when present.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function updateRegistration($params = [], array $headers = []): array
    {
        return $this->client->call('updateRegistration', $params, $headers);
    }

    /**
     * POST /api/{version}/webinar/registration/media
     *
     * Required: kind, file.
     * Optional: room, meeting_id.
     * Files: file (a path, a resource, a PSR-7 stream, an SplFileInfo or a
     *   \MeetHourApp\Client\Upload); sent as multipart/form-data when present.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function uploadRegistrationMedia($params = [], array $headers = []): array
    {
        return $this->client->call('uploadRegistrationMedia', $params, $headers);
    }

    /**
     * POST /api/{version}/webinar/registrants/view
     *
     * Optional: room, meeting_id, registrant_id, email.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function viewRegistrant($params = [], array $headers = []): array
    {
        return $this->client->call('viewRegistrant', $params, $headers);
    }

    /**
     * POST /api/{version}/webinar/registrants/delete
     *
     * Optional: room, meeting_id, registrant_id, email, registrant_ids.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function deleteRegistrants($params = [], array $headers = []): array
    {
        return $this->client->call('deleteRegistrants', $params, $headers);
    }

    /**
     * POST /api/{version}/webinar/registrants/resend
     *
     * Optional: room, meeting_id, registrant_id, email.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function resendRegistrantEmail($params = [], array $headers = []): array
    {
        return $this->client->call('resendRegistrantEmail', $params, $headers);
    }

    /**
     * POST /api/{version}/webinar/registrants/import
     *
     * Optional: room, meeting_id, registrants, contact_group_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function importRegistrants($params = [], array $headers = []): array
    {
        return $this->client->call('importRegistrants', $params, $headers);
    }

    /**
     * POST /api/{version}/webinar/registrants/export
     *
     * Optional: room, meeting_id.
     * Returns the response body as text (CSV), not decoded JSON.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return string
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function exportRegistrants($params = [], array $headers = []): string
    {
        return $this->client->callText('exportRegistrants', $params, $headers);
    }

    /**
     * POST /api/{version}/webinar/payments/list
     *
     * Optional: room, meeting_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function listWebinarPayments($params = [], array $headers = []): array
    {
        return $this->client->call('listWebinarPayments', $params, $headers);
    }

    /**
     * POST /api/{version}/webinar/participants/list
     *
     * Optional: room, meeting_id.
     * Available once portal PR #1581 is deployed; until then the API answers 404.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function listParticipants($params = [], array $headers = []): array
    {
        return $this->client->call('listParticipants', $params, $headers);
    }

    /**
     * POST /api/{version}/webinar/participants/add
     *
     * Required: name, role.
     * Optional: room, meeting_id, email, initial_destination, id, notify.
     * Available once portal PR #1581 is deployed; until then the API answers 404.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function addParticipant($params = [], array $headers = []): array
    {
        return $this->client->call('addParticipant', $params, $headers);
    }

    /**
     * POST /api/{version}/webinar/participants/update
     *
     * Optional: room, meeting_id, participant_id, email, role, initial_destination, name, notify.
     * Available once portal PR #1581 is deployed; until then the API answers 404.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function updateParticipant($params = [], array $headers = []): array
    {
        return $this->client->call('updateParticipant', $params, $headers);
    }

    /**
     * POST /api/{version}/webinar/participants/remove
     *
     * Optional: room, meeting_id, participant_id, email, notify.
     * Available once portal PR #1581 is deployed; until then the API answers 404.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function removeParticipant($params = [], array $headers = []): array
    {
        return $this->client->call('removeParticipant', $params, $headers);
    }
}
