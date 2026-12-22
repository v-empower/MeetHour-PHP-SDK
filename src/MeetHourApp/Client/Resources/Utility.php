<?php

namespace MeetHourApp\Client\Resources;

/**
 * Reference data: timezones, countries and plan features.
 *
 * Generated from spec/endpoints.json.
 */
final class Utility extends AbstractResource
{
    /**
     * POST /api/{version}/getCountrylist
     *
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function getCountries($params = [], array $headers = []): array
    {
        return $this->client->call('getCountries', $params, $headers);
    }

    /**
     * POST /api/{version}/getTimezone
     *
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function getTimezones($params = [], array $headers = []): array
    {
        return $this->client->call('getTimezones', $params, $headers);
    }

    /**
     * POST /api/{version}/all-features
     *
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function getAllFeatures($params = [], array $headers = []): array
    {
        return $this->client->call('getAllFeatures', $params, $headers);
    }
}
