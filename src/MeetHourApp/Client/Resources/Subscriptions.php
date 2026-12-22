<?php

namespace MeetHourApp\Client\Resources;

/**
 * The account's subscriptions: view, change, pause, cancel and resume.
 *
 * Generated from spec/endpoints.json.
 */
final class Subscriptions extends AbstractResource
{
    /**
     * POST /api/{version}/subscription/mysubscription
     *
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function mySubscription($params = [], array $headers = []): array
    {
        return $this->client->call('mySubscription', $params, $headers);
    }

    /**
     * POST /api/{version}/subscription/cancelSubscription
     *
     * Optional: cancel_type.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function cancelSubscription($params = [], array $headers = []): array
    {
        return $this->client->call('cancelSubscription', $params, $headers);
    }

    /**
     * POST /api/{version}/subscription/resumeSubscription
     *
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function resumeSubscription($params = [], array $headers = []): array
    {
        return $this->client->call('resumeSubscription', $params, $headers);
    }

    /**
     * POST /api/{version}/subscription/refundPreview
     *
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function refundPreview($params = [], array $headers = []): array
    {
        return $this->client->call('refundPreview', $params, $headers);
    }

    /**
     * POST /api/{version}/subscription/pauseSubscription
     *
     * Required: months.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function pauseSubscription($params = [], array $headers = []): array
    {
        return $this->client->call('pauseSubscription', $params, $headers);
    }

    /**
     * POST /api/{version}/subscription/cancelScheduledChange
     *
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function cancelScheduledChange($params = [], array $headers = []): array
    {
        return $this->client->call('cancelScheduledChange', $params, $headers);
    }

    /**
     * POST /api/{version}/subscription/updateLicenceQty
     *
     * Optional: qty.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function updateLicenceQuantity($params = [], array $headers = []): array
    {
        return $this->client->call('updateLicenceQuantity', $params, $headers);
    }

    /**
     * POST /api/{version}/subscription/updateSubscription
     *
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function updateSubscription($params = [], array $headers = []): array
    {
        return $this->client->call('updateSubscription', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/list_user_subcriptions
     *
     * Optional: client_subscription_id, current_client_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function listUserSubscriptions($params = [], array $headers = []): array
    {
        return $this->client->call('listUserSubscriptions', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/switch-subscription
     *
     * Required: subscription_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function switchSubscription($params = [], array $headers = []): array
    {
        return $this->client->call('switchSubscription', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/default-subscription-meeting-invitation
     *
     * Required: subscription_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function defaultSubscriptionMeetingInvitation($params = [], array $headers = []): array
    {
        return $this->client->call('defaultSubscriptionMeetingInvitation', $params, $headers);
    }
}
