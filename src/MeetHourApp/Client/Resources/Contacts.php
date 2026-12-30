<?php

namespace MeetHourApp\Client\Resources;

/**
 * Contacts, contact groups and contact search.
 *
 * Generated from spec/endpoints.json.
 */
final class Contacts extends AbstractResource
{
    /**
     * POST /api/{version}/customer/addcontact
     *
     * Required: email, firstname.
     * Optional: country_code, image, is_show_portal, lastname, phone, subscription_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function addContact($params = [], array $headers = []): array
    {
        return $this->client->call('addContact', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/editcontact
     *
     * Required: contact_id, email, firstname.
     * Optional: country_code, image, is_show_portal, lastname, phone.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function editContact($params = [], array $headers = []): array
    {
        return $this->client->call('editContact', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/deletecontact
     *
     * Required: contact_id.
     * Optional: subscription_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function deleteContact($params = [], array $headers = []): array
    {
        return $this->client->call('deleteContact', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/addgroup
     *
     * Required: name.
     * Optional: description, image, subscription_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function addGroup($params = [], array $headers = []): array
    {
        return $this->client->call('addGroup', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/editgroup
     *
     * Required: group_id, name.
     * Optional: description, image.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function editGroup($params = [], array $headers = []): array
    {
        return $this->client->call('editGroup', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/deletegroup
     *
     * Required: group_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function deleteGroup($params = [], array $headers = []): array
    {
        return $this->client->call('deleteGroup', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/groups
     *
     * Optional: filter_by_subscription_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function listGroups($params = [], array $headers = []): array
    {
        return $this->client->call('listGroups', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/contacts
     *
     * Optional: exclude_hosts, filter_by_subscription_id, from_user_id, group_id, limit, page.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function listContacts($params = [], array $headers = []): array
    {
        return $this->client->call('listContacts', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/addcontacttogroup
     *
     * Required: contact_id, group_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function addContactToGroup($params = [], array $headers = []): array
    {
        return $this->client->call('addContactToGroup', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/groupcontacts
     *
     * Required: group_id.
     * Optional: include_contacts, limit, page.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function listGroupContacts($params = [], array $headers = []): array
    {
        return $this->client->call('listGroupContacts', $params, $headers);
    }

    /**
     * POST /api/{version}/meeting/getContactSearch
     *
     * Required: search_string.
     * Optional: filter_by_subscription_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function searchContacts($params = [], array $headers = []): array
    {
        return $this->client->call('searchContacts', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/addmultiplecontactstogroup
     *
     * Required: contact_id, group_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function addContactsToGroup($params = [], array $headers = []): array
    {
        return $this->client->call('addContactsToGroup', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/removemultiplecontactsfromgroup
     *
     * Required: contact_id, group_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function removeContactsFromGroup($params = [], array $headers = []): array
    {
        return $this->client->call('removeContactsFromGroup', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/importgroupcontacts
     *
     * Required: group_id.
     * Optional: contacts, csv, subscription_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function importGroupContacts($params = [], array $headers = []): array
    {
        return $this->client->call('importGroupContacts', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/copymultiplecontacts
     *
     * Optional: contact_list_copy, copy_subscription_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function copyContacts($params = [], array $headers = []): array
    {
        return $this->client->call('copyContacts', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/movemultiplecontacts
     *
     * Optional: contact_list_move, move_subscription_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function moveContacts($params = [], array $headers = []): array
    {
        return $this->client->call('moveContacts', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/assign_contacts
     *
     * Optional: all_contacts, contact_list, from_user_id, to_user_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function assignContacts($params = [], array $headers = []): array
    {
        return $this->client->call('assignContacts', $params, $headers);
    }
}
