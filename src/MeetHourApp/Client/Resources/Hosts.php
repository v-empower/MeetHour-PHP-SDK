<?php

namespace MeetHourApp\Client\Resources;

/**
 * Additional hosts on the account and their permissions.
 *
 * Generated from spec/endpoints.json.
 */
final class Hosts extends AbstractResource
{
    /**
     * POST /api/{version}/customer/addhost
     *
     * Required: subscription_id, usercontact_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function addHost($params = [], array $headers = []): array
    {
        return $this->client->call('addHost', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/edithost
     *
     * Required: host_id, usercontact_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function editHost($params = [], array $headers = []): array
    {
        return $this->client->call('editHost', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/deletehost
     *
     * Required: host_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function deleteHost($params = [], array $headers = []): array
    {
        return $this->client->call('deleteHost', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/hosts
     *
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function listHosts($params = [], array $headers = []): array
    {
        return $this->client->call('listHosts', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/hostpermissions
     *
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function listHostPermissions($params = [], array $headers = []): array
    {
        return $this->client->call('listHostPermissions', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/savehostpermissions
     *
     * Required: host_id.
     * Optional: config_settings, create_contact, developer_settings, get_all_analytics, get_all_contacts,
     *   get_all_invoices, get_all_recordings, get_own_analytics, get_own_contacts, get_own_invoice,
     *   get_own_recordings, theme_settings, ui_settings.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function saveHostPermissions($params = [], array $headers = []): array
    {
        return $this->client->call('saveHostPermissions', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/gethostpermissions
     *
     * Required: host_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function getHostPermissions($params = [], array $headers = []): array
    {
        return $this->client->call('getHostPermissions', $params, $headers);
    }
}
