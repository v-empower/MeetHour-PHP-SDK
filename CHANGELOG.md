# Changelog

## 1.2.0 - 2026-12-22

### Added
- `MeetHourApp\Client\MeetHourClient`, covering all 114 public endpoints of API v1.2 (plus v1.3 meeting analytics), grouped as `auth`, `account`, `contacts`, `hosts`, `meetings`, `recordings`, `storage`, `analytics`, `notifications`, `subscriptions`, `webinars` and `utility`. Every method is also available directly on the client.
- Endpoints that Meet Hour documents as private (used only by its own apps and conference servers) are not included: register, social login, all-features, recording/live-stream settings lookups, email/SMS verification, moderator options and total participants.
- New endpoints: hosts and host permissions, contact groups and bulk contact actions, group import, cancel meeting, edit/delete a recurring occurrence, add participants, moderator options, archived meetings, personal room, transcriptions and quota, live-stream and storage settings, analytics (v1.2 and v1.3), usage analytics, meeting feedback, notification centre, theme mode, languages, subscription manage/pause/resume/refund preview/switch, and webinars (schedule, view, list, delete, role tokens, registrants).
- Webinar registration (portal PR #1576): `viewRegistration`, `updateRegistration` (with an optional `banner` file), `uploadRegistrationMedia`, `viewRegistrant`, `deleteRegistrants`, `resendRegistrantEmail`, `importRegistrants`, `exportRegistrants` (returns the CSV as a string) and `listWebinarPayments`. `scheduleWebinar` takes `registration` and `notify`.
- Webinar participants: `listParticipants`, `addParticipant`, `updateParticipant` and `removeParticipant`. They work once Meet Hour deploys portal PR #1581; until then the API answers 404.
- File uploads: fields that take a file accept a path, a resource, a PSR-7 stream, an `SplFileInfo` or `MeetHourApp\Client\Upload`, and the request is then sent as `multipart/form-data`. `callText()` calls endpoints that return text.
- Per-instance base URL, API version, timeout and tokens. Login and refresh keep the tokens on the client, and an expired token is refreshed and the call retried once.
- Exceptions: `MeetHourApiException` (status, API code, message, validation errors, body), `MeetHourValidationException` (missing required fields, checked before sending) and `MeetHourNetworkException`.
- `MeetHourApp\Webhooks\Webhook`: `verifySignature()`, `parseEvent()` and `constructEvent()` for the `X-Signature` HMAC-SHA256 header.
- The Laravel service provider binds `MeetHourClient`, configured from `config('services.meethour')`.
- PHPUnit tests, including a coverage test against `spec/endpoints.json` and an opt-in live smoke test.

### Changed
- `MHApiService` is deprecated but keeps working. It no longer prints errors: on an HTTP error it returns the error body the API sent (or `success: false`, `status_code`, `message` and `body` when the body isn't JSON). Requests time out after 30 seconds.
- `MHApiService`: a network failure (DNS, timeout, connection refused) throws `MeetHourApp\Exceptions\MHApiException` (a `MeetHourException`) instead of printing and returning `null`. `MHApiService::throwOnHttpErrors(true)` throws it for HTTP errors too, with `getStatusCode()` and `getResponseBody()`.
- `MHApiService`: `login()` and `getRefreshToken()` save the access token, and a method called with `''` as the token uses it. New `getAccessToken()` / `setAccessToken()`; an explicit token always wins. The login call no longer sends an empty `Authorization: Bearer` header. `setHttpHandler()` takes a custom Guzzle handler (for tests).
- `ScheduleMeeting` defaults to a one-hour duration. `ScheduleMeeting` and `EditMeeting` gain `allow_join_before`, `show_in_portal`, `subscription_id`, `ghostusers`, `meeting_settings` and an `$extra` array for any other field.
- `weeklyWeekDays` on `ScheduleMeeting`/`EditMeeting` takes an array of weekdays, as the API requires (it was typed `int`, so weekly recurrence couldn't be sent).
- `ScheduleMeeting`/`EditMeeting` take `presentation_mode`, `share_audio` and `share_video` (1/0, optional; sent only when set). Meet Hour's API accepts them from portal PR #1563; an older server ignores them.
- `login`/`refreshToken` throw `MeetHourApiException` when the response has no `access_token`: wrong credentials come back as HTTP 200 with `error: invalid_grant`.
- `getTimezones`/`getCountries` send the bearer token, which the API requires.
- `addContactsToGroup`/`removeContactsFromGroup` send `contact_id` as a list (a single ID is wrapped).
- No visitors-mode fields on meetings: the API no longer offers `enable_visitors_mode`, `visitors_toggle_mode` or `visitors_auto_promote` on schedule/edit meeting (portal PR #1579) and ignores them if sent. Webinar audience settings are unchanged.
- PSR-4 autoloading of the `MeetHourApp\` namespace. `src/autoload.php` is no longer needed with Composer (kept for setups without it).
- Supports PHP 7.4 through 8.6, tested on each in GitHub Actions. `illuminate/support` is now only suggested, so non-Laravel projects no longer install it.
- `composer.lock` is no longer committed (it's a library).
