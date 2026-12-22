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
     *   monthlyByWeekdayIndex, montlyByWeekday, montlyByWeekdayIndex, options, recurring_type,
     *   repeat_interval, send_calendar_invite, show_in_portal, subscription_id,
     *   visitors_auto_promote, visitors_toggle_mode, weeklyWeekDays.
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
     *   options, passcode, recipientUpdateChoice, recurring_type, repeat_interval,
     *   send_calendar_invite, show_in_portal, subscription_id, visitors_auto_promote,
     *   visitors_toggle_mode, weeklyWeekDays.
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
     * POST /api/{version}/meeting/totalparticipants
     *
     * Optional: meeting_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function totalParticipants($params = [], array $headers = []): array
    {
        return $this->client->call('totalParticipants', $params, $headers);
    }

    /**
     * POST /api/{version}/meeting/moderatoroptions
     *
     * Required: meeting_id.
     * Optional: ALLOW_GUEST, ALLOW_JOIN_BEFORE_HOST, AUTO_CAPTION_ON_RECORDING, AUTO_START_LIVESTREAMING,
     *   AUTO_START_RECORDING, AUTO_START_TRANSCRIBE, BREAKOUT_ROOMS_ALLOWED, CHAT_PRESERVE,
     *   CHAT_RESTORE, CP_CONNECT, DISABLE_JOIN_LEAVE_NOTIFICATIONS,
     *   DISABLE_SCREEN_SHARING_FOR_GUEST, DONOR_BOX, ENABLE_BREAKOUT_ROOMS, ENABLE_EMBEED_MEETING,
     *   ENABLE_LIVESTREAM, ENABLE_LOBBY, ENABLE_RECORDING, ENABLE_TRANSCRIPTION_MODE,
     *   ENABLE_VISITORS_MODE, FOCUS_MODE, FORCE_MUTE_PARTICIPANTS, FORCE_VIDEO_MUTE_PARTICIPANTS,
     *   HIDE_PARTICIPANT_DETAILS_VISIBILITY_CALENDAR_INVITE, JOIN_ANYTIME, LIVEPAD,
     *   MUTE_PARTICIPANTS, RECORDING_CONSENT_DIALOG, TRANSCRIPTION_QUOTA_EXCEEDED,
     *   VIDEO_MUTE_PARTICIPANTS, VISITORS_AUTO_PROMOTE, VISITORS_TOGGLE_MODE, WHITE_BOARD,
     *   disabledSounds.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function moderatorOptions($params = [], array $headers = []): array
    {
        return $this->client->call('moderatorOptions', $params, $headers);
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
     *   enable_meeting_transcriptions, enable_recording, livepad, preserve_chat_in_meeting,
     *   restore_chat_in_meeting, white_board.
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
