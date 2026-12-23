<?php

namespace MeetHourApp\Client\Resources;

/**
 * Meeting analytics, usage analytics and participant feedback.
 *
 * Generated from spec/endpoints.json.
 */
final class Analytics extends AbstractResource
{
    /**
     * POST /api/{version}/customer/analytics
     *
     * Optional: filter_by_subscription_id, limit, meeting_id, page.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function listAnalytics($params = [], array $headers = []): array
    {
        return $this->client->call('listAnalytics', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/usage_analytics
     *
     * Optional: from_date, timezone, to_date.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function usageAnalytics($params = [], array $headers = []): array
    {
        return $this->client->call('usageAnalytics', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/meeting_analytics
     *
     * Required: meeting_id.
     * Optional: date.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function meetingAnalytics($params = [], array $headers = []): array
    {
        return $this->client->call('meetingAnalytics', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/meeting_feedback
     *
     * Optional: comment, comments_total, data, date, dates, from_date, limit, meeting_id, origin, page,
     *   participants, rating, ratings, summary, to_date.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function meetingFeedback($params = [], array $headers = []): array
    {
        return $this->client->call('meetingFeedback', $params, $headers);
    }

    /**
     * POST /api/v1.3/customer/meeting_analytics
     *
     * Required: meeting_id.
     * Optional: date.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function meetingAnalyticsV13($params = [], array $headers = []): array
    {
        return $this->client->call('meetingAnalyticsV13', $params, $headers);
    }
}
