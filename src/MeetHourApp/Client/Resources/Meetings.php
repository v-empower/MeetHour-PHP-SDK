<?php

namespace MeetHourApp\Client\Resources;

/**
 * Scheduling, editing, cancelling and listing meetings, recurring occurrences and join tokens (JWT).
 *
 * Generated from spec/endpoints.json.
 */
final class Meetings extends AbstractResource
{
    /**
     * POST /api/{version}/getjwt
     *
     * Required: meeting_id.
     * Optional: app_user_email, app_user_id, app_user_name, config, contact_id, is_host, role, ui_config.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function generateJwt($params = [], array $headers = []): array
    {
        return $this->client->call('generateJwt', $params, $headers);
    }

    /**
     * POST /api/{version}/meeting/upcomingmeetings
     *
     * Optional: filter_by_subscription_id, limit, page, show_all.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function upcomingMeetings($params = [], array $headers = []): array
    {
        return $this->client->call('upcomingMeetings', $params, $headers);
    }

    /**
     * POST /api/{version}/meeting/completedmeetings
     *
     * Optional: filter_by_subscription_id, limit, page, show_all.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function completedMeetings($params = [], array $headers = []): array
    {
        return $this->client->call('completedMeetings', $params, $headers);
    }

    /**
     * POST /api/{version}/meeting/missedmeetings
     *
     * Optional: filter_by_subscription_id, limit, page, show_all.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function missedMeetings($params = [], array $headers = []): array
    {
        return $this->client->call('missedMeetings', $params, $headers);
    }

    /**
     * POST /api/{version}/meeting/personalroom
     *
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function personalRoom($params = [], array $headers = []): array
    {
        return $this->client->call('personalRoom', $params, $headers);
    }

    /**
     * POST /api/{version}/meeting/deletemeeting
     *
     * Required: meeting_id.
     * Optional: occurrence_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function deleteMeeting($params = [], array $headers = []): array
    {
        return $this->client->call('deleteMeeting', $params, $headers);
    }

    /**
     * POST /api/{version}/meeting/removeAttendeeMeeting
     *
     * Required: id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function removeAttendee($params = [], array $headers = []): array
    {
        return $this->client->call('removeAttendee', $params, $headers);
    }

    /**
     * POST /api/{version}/meeting/schedulemeeting
     *
     * Required: duration_hr, duration_min, meeting_date, meeting_meridiem, meeting_name, meeting_time, passcode, timezone.
     * Optional: additional_webinar_fields, agenda, allow_join_before, attend, client_app_meeting,
     *   default_recording_storage, enable_pre_registration, enable_visitors_mode, endBy,
     *   end_date_time, end_times, ghostusers, groups, hostusers, instructions, is_recurring,
     *   is_show_portal, live_stream_settings, meeting_agenda, meeting_id, meeting_image,
     *   meeting_settings, meeting_topic, monthlyBy, monthlyByDay, monthlyByWeekday,
     *   monthlyByWeekdayIndex, montlyByWeekday, montlyByWeekdayIndex, options, presentation_mode,
     *   recurring_type, repeat_interval, send_calendar_invite, share_audio, share_video,
     *   show_in_portal, subscription_id, visitors_auto_promote, visitors_toggle_mode,
     *   weeklyWeekDays.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function scheduleMeeting($params = [], array $headers = []): array
    {
        return $this->client->call('scheduleMeeting', $params, $headers);
    }

    /**
     * POST /api/{version}/meeting/editmeeting
     *
     * Required: duration_hr, duration_min, meeting_date, meeting_id, meeting_meridiem, meeting_time, timezone.
     * Optional: additional_webinar_fields, agenda, allow_join_before, allow_join_before_host, attend,
     *   default_recording_storage, enable_pre_registration, enable_visitors_mode, endBy,
     *   end_date_time, end_times, ghostusers, groups, hostusers, instructions, is_recurring,
     *   is_show_portal, live_stream_settings, meeting_agenda, meeting_name, meeting_settings,
     *   meeting_topic, monthlyBy, monthlyByDay, montlyByWeekday, montlyByWeekdayIndex, old_attend,
     *   options, passcode, presentation_mode, recipientUpdateChoice, recurring_type,
     *   repeat_interval, send_calendar_invite, share_audio, share_video, show_in_portal,
     *   subscription_id, visitors_auto_promote, visitors_toggle_mode, weeklyWeekDays.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function editMeeting($params = [], array $headers = []): array
    {
        return $this->client->call('editMeeting', $params, $headers);
    }

    /**
     * POST /api/{version}/meeting/viewmeeting
     *
     * Required: meeting_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function viewMeeting($params = [], array $headers = []): array
    {
        return $this->client->call('viewMeeting', $params, $headers);
    }

    /**
     * POST /api/{version}/meeting/archivemeeting
     *
     * Required: id.
     * Optional: meeting_id, send_calendar_invite.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function archiveMeeting($params = [], array $headers = []): array
    {
        return $this->client->call('archiveMeeting', $params, $headers);
    }

    /**
     * POST /api/{version}/meeting/archivmeetinglist
     *
     * Optional: filter_by_subscription_id, limit, page, show_all.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function archivedMeetings($params = [], array $headers = []): array
    {
        return $this->client->call('archivedMeetings', $params, $headers);
    }

    /**
     * POST /api/{version}/meeting/editpersonal_meeting
     *
     * Required: id, meeting_description, meeting_id, meeting_name, meeting_password.
     * Optional: ALLOW_JOIN_BEFORE_HOST, allow_join_before_host, click_pledge_connect, donor_box_donation,
     *   enable_breakout_rooms, enable_focus_mode, enable_livestream, enable_loby,
     *   enable_meeting_transcriptions, enable_recording, livepad, presentation_mode,
     *   preserve_chat_in_meeting, restore_chat_in_meeting, share_audio, share_video, white_board.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function editPersonalMeeting($params = [], array $headers = []): array
    {
        return $this->client->call('editPersonalMeeting', $params, $headers);
    }

    /**
     * POST /api/{version}/meeting/cancelmeeting
     *
     * Required: meeting_id.
     * Optional: occurrence_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function cancelMeeting($params = [], array $headers = []): array
    {
        return $this->client->call('cancelMeeting', $params, $headers);
    }

    /**
     * POST /api/{version}/meeting/update-occurrence
     *
     * Required: meeting_date, meeting_id, meeting_meridiem, meeting_time, occurrence_id, timezone.
     * Optional: recipientUpdateChoice.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function updateOccurrence($params = [], array $headers = []): array
    {
        return $this->client->call('updateOccurrence', $params, $headers);
    }

    /**
     * POST /api/{version}/meeting/delete-meeting-occurrence
     *
     * Optional: meeting_id, occurrence_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function deleteOccurrence($params = [], array $headers = []): array
    {
        return $this->client->call('deleteOccurrence', $params, $headers);
    }

    /**
     * POST /api/{version}/meeting/changeSubscription
     *
     * Required: meeting_id, subscription_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function changeMeetingSubscription($params = [], array $headers = []): array
    {
        return $this->client->call('changeMeetingSubscription', $params, $headers);
    }

    /**
     * POST /api/{version}/meeting/add-participants-to-meeting
     *
     * Required: meeting_id, participants.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function addParticipants($params = [], array $headers = []): array
    {
        return $this->client->call('addParticipants', $params, $headers);
    }
}
