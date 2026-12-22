<?php

namespace MeetHourApp\Client\Resources;

/**
 * Cloud recordings and transcriptions.
 *
 * Generated from spec/endpoints.json.
 */
final class Recordings extends AbstractResource
{
    /**
     * POST /api/{version}/customer/recordsettings
     *
     * Required: meeting_id.
     * Optional: filter_by.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function getRecordingSettings($params = [], array $headers = []): array
    {
        return $this->client->call('getRecordingSettings', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/videorecordinglist
     *
     * Optional: filter_by, filter_by_subscription_id, limit, meeting_id, page.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function listRecordings($params = [], array $headers = []): array
    {
        return $this->client->call('listRecordings', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/deleterecording
     *
     * Required: recording_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function deleteRecording($params = [], array $headers = []): array
    {
        return $this->client->call('deleteRecording', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/getsinglerecording
     *
     * Required: recording_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function getRecording($params = [], array $headers = []): array
    {
        return $this->client->call('getRecording', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/transcriptionslist
     *
     * Optional: filter_by_subscription_id, limit, meeting_id, page.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function listTranscriptions($params = [], array $headers = []): array
    {
        return $this->client->call('listTranscriptions', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/viewtranscription
     *
     * Required: transcription_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function viewTranscription($params = [], array $headers = []): array
    {
        return $this->client->call('viewTranscription', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/transcriptionquota
     *
     * Optional: current_subcription_plan, price, total_host_accounts.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function getTranscriptionQuota($params = [], array $headers = []): array
    {
        return $this->client->call('getTranscriptionQuota', $params, $headers);
    }
}
