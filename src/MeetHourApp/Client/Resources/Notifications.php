<?php

namespace MeetHourApp\Client\Resources;

/**
 * Notification settings and the notification centre.
 *
 * Generated from spec/endpoints.json.
 */
final class Notifications extends AbstractResource
{
    /**
     * POST /api/{version}/customer/notifications
     *
     * Required: email_notification, participant_notify_email, push_notification, sms_notification.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function saveNotificationSettings($params = [], array $headers = []): array
    {
        return $this->client->call('saveNotificationSettings', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/notification_centre
     *
     * Optional: limit, page, unread_only.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function notificationCentre($params = [], array $headers = []): array
    {
        return $this->client->call('notificationCentre', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/notification_centre/read
     *
     * Required: ids.
     * Optional: all.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function markNotificationsRead($params = [], array $headers = []): array
    {
        return $this->client->call('markNotificationsRead', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/notification_centre/device
     *
     * Required: token.
     * Optional: app_version, platform.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function registerDevice($params = [], array $headers = []): array
    {
        return $this->client->call('registerDevice', $params, $headers);
    }
}
