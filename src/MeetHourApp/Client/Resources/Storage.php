<?php

namespace MeetHourApp\Client\Resources;

/**
 * Recording storage providers and live-stream settings.
 *
 * Generated from spec/endpoints.json.
 */
final class Storage extends AbstractResource
{
    /**
     * POST /api/{version}/customer/livestreamsettings
     *
     * Required: meeting_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function getLiveStreamSettings($params = [], array $headers = []): array
    {
        return $this->client->call('getLiveStreamSettings', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/savelivestreamsettings
     *
     * Optional: customrtmp_stream_key, customrtmps_stream_key, facebook_stream_key, instagram_stream_key,
     *   linkedin_stream_key, meethour_recording, twich_stream_key, vimeo_stream_key,
     *   youtube_stream_key.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function saveLiveStreamSettings($params = [], array $headers = []): array
    {
        return $this->client->call('saveLiveStreamSettings', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/default_livestream_settings
     *
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function saveDefaultLiveStreamSettings($params = [], array $headers = []): array
    {
        return $this->client->call('saveDefaultLiveStreamSettings', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/savedropboxtoken
     *
     * Required: dropbox_token, expires, meeting_id, refresh_token.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function saveDropboxToken($params = [], array $headers = []): array
    {
        return $this->client->call('saveDropboxToken', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/saveonedrivetoken
     *
     * Required: expires_in, meeting_id, onedrive_token, refresh_token.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function saveOneDriveToken($params = [], array $headers = []): array
    {
        return $this->client->call('saveOneDriveToken', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/save_default_storage
     *
     * Required: default_recording_storage.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function saveDefaultStorage($params = [], array $headers = []): array
    {
        return $this->client->call('saveDefaultStorage', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/onedriveauth
     *
     * Required: code, code_verifier, grant_type, redirect_uri, refresh_token.
     * Optional: scope.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function oneDriveAuth($params = [], array $headers = []): array
    {
        return $this->client->call('oneDriveAuth', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/logoutCloudProviders
     *
     * Required: provider.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function logoutCloudProviders($params = [], array $headers = []): array
    {
        return $this->client->call('logoutCloudProviders', $params, $headers);
    }
}
