# meethour/php-sdk

PHP SDK for the [Meet Hour](https://meethour.io) video conferencing API. It covers every public endpoint of API v1.2 (114 endpoints): meetings (including recurring occurrences), join tokens, contacts and groups, hosts, recordings and transcriptions, analytics, notifications, subscriptions and webinars (with registration, registrants, payments and participants). It also verifies webhook signatures.

- PHP 7.4 through 8.6 (tested on every version in CI), Guzzle 7.
- Works in plain PHP, Laravel (the service provider is auto-discovered), CodeIgniter, WordPress and any Composer project.
- Example app: [MeetHour-Web-MobileSDKs / Web/PHP](https://github.com/v-empower/MeetHour-Web-MobileSDKs/tree/master/Web/PHP)
- API reference: [docs.v-empower.com/docs/MeetHour-API](https://docs.v-empower.com/docs/MeetHour-API/)

![The plain PHP example app, built on this SDK, connected to an account: next meeting, shortcuts and counts](https://raw.githubusercontent.com/v-empower/MeetHour-PHP-SDK/master/screenshot.png)

## Before you start

1. Sign up at [meethour.io](https://meethour.io) on the Developer plan or higher. The free trial is 2 days without a card, or 5 days if you add a card.
2. In the portal, open **Developers** and copy the **Client ID** and **Client Secret**.
3. Keep them on your server (environment variables, config). Never send the client secret to a browser or a mobile app.

## Install

Version 1.2.0 (the `MeetHourClient` described here) is not on Packagist yet; Packagist has 1.0.x (`MHApiService` only).
Until the release, install it from this repository's `master` branch:

```bash
composer config repositories.meethour-php-sdk vcs https://github.com/v-empower/MeetHour-PHP-SDK.git
composer require "meethour/php-sdk:dev-master as 1.2.0"
```

After the release this becomes `composer require meethour/php-sdk:^1.2`, and the `repositories` entry can go.

## Quick start

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use MeetHourApp\Client\MeetHourClient;
use MeetHourApp\Exceptions\MeetHourApiException;
use MeetHourApp\Exceptions\MeetHourException;

$client = new MeetHourClient([
    'client_id' => getenv('MEETHOUR_CLIENT_ID'),
    'client_secret' => getenv('MEETHOUR_CLIENT_SECRET'),
]);

try {
    // Signs in and keeps the access and refresh tokens on the client.
    $client->login(['username' => getenv('MEETHOUR_USERNAME'), 'password' => getenv('MEETHOUR_PASSWORD')]);

    $meeting = $client->meetings->scheduleMeeting([
        'meeting_name' => 'Weekly sync',
        'passcode' => '123456',
        'meeting_date' => '24-12-2026',   // dd-mm-YYYY
        'meeting_time' => '10:00',
        'meeting_meridiem' => 'AM',
        'duration_hr' => 1,
        'duration_min' => 0,
        'timezone' => 'Asia/Kolkata',
        'send_calendar_invite' => 1,
        // Optional, 1 or 0 (on when left out): Presentation mode, Share audio, Share video.
        'share_video' => 0,
    ]);
    $meetingId = $meeting['data']['meeting_id'];

    // A JWT lets someone join the meeting as themselves (pass is_host = 1 for the host).
    $jwt = $client->meetings->generateJwt(['meeting_id' => $meetingId, 'contact_id' => 42]);
    echo $jwt['jwt'];
} catch (MeetHourApiException $e) {
    // The API refused the request: $e->getStatus(), $e->getApiCode(), $e->getMessage(), $e->getErrors()
} catch (MeetHourException $e) {
    // A required field was missing (MeetHourValidationException), or there was no connection (MeetHourNetworkException)
}
```

Every method takes an array of request fields (or a request object from `MeetHourApp\Types`) and returns the decoded JSON response as an array. Fields the SDK doesn't list are sent as they are, so new API fields work without an SDK update.

### Client options

| Option | Default | |
|---|---|---|
| `client_id`, `client_secret` | – | Used by `login`, `refreshToken` and `forgotPassword` when the call doesn't pass them. |
| `access_token` | – | Use a token you already have instead of calling `login`. |
| `refresh_token` | – | With `client_id`/`client_secret`, an expired access token is refreshed once and the call is retried. |
| `auto_refresh` | `true` | Set to `false` to turn off the retry above. |
| `base_url` | `https://api.meethour.io` | |
| `api_version` | `v1.2` | |
| `timeout` | `30` | Seconds. |
| `http_client` | new Guzzle client | Any `GuzzleHttp\ClientInterface`, for example one with your own middleware or proxy. |

Each client keeps its own base URL and tokens, so one process can talk to several accounts.

### Errors

All exceptions extend `MeetHourApp\Exceptions\MeetHourException`:

- `MeetHourApiException`: HTTP 4xx/5xx, or HTTP 200 with `"success": false`. Has `getStatus()`, `getApiCode()`, `getMessage()`, `getErrors()` (validation errors by field), `getBody()` and `getRawBody()`.
- `MeetHourValidationException`: a required field was missing, so nothing was sent. Has `getMissingFields()`.
- `MeetHourNetworkException`: no answer (DNS, connection, TLS, timeout). The cause is in `getPrevious()`.

### Full HD / Ultra HD video

Set `video_quality` when you schedule or edit a meeting: `"1080"` (Full HD), `"2160"` (Ultra HD / 4K), `"auto"`, or `""` to use the account's Config Settings. Leave it out (or `null` on `EditMeeting`) to keep the saved value. Full HD / Ultra HD need the meeting owner's plan (Developer, Webinar, Enterprise or Enterprise Self Host) or exclusive access from Meet Hour; otherwise the API answers code `1151` (an unknown value answers `1152`).

```php
try {
    $meeting = $client->meetings->scheduleMeeting([
        'meeting_name' => 'Product demo',
        'passcode' => '123456',
        'meeting_date' => '15-01-2027',
        'meeting_time' => '10:00',
        'meeting_meridiem' => 'AM',
        'timezone' => 'America/New_York',
        'video_quality' => '1080',   // Full HD
    ]);
} catch (MeetHourApiException $e) {
    if ((int) $e->getApiCode() === 1151) {
        // The plan does not include Full HD / Ultra HD
    }
}

// Start one participant's join token in Ultra HD (a starting quality and ceiling, not a lock).
// 720, 480, 360 or 240 still lock the meeting to that quality.
$jwt = $client->meetings->generateJwt([
    'meeting_id' => $meeting['data']['meeting_id'],
    'config' => ['customResolution' => 2160],
]);
```

With the 1.x classes, set `$scheduleBody->video_quality` on `ScheduleMeeting` / `EditMeeting` and `$jwtBody->config` on `GenerateJwt`.

In the meeting, Ultra HD is used only in one-to-one calls and Full HD for up to two videos at once; the quality steps down automatically on hot or slow devices, on cameras that cannot capture it and on slow connections. The mobile apps receive Full HD but never send it.

### Join a meeting

Generate the JWT on your server. Then open the conference with the [JavaScript SDK](https://github.com/v-empower/MeetHour-Web-MobileSDKs/tree/master/Web/Javascript/Generic-Javascript), or link to `https://meethour.io/<meeting_id>?mt=<jwt>`. Webinar role links (moderator, panelist, presenter, participant, visitor) come from `$client->webinars->webinarToken()`.

### Webhooks

```php
use MeetHourApp\Webhooks\Webhook;

$raw = file_get_contents('php://input');
try {
    $event = Webhook::constructEvent($raw, $_SERVER['HTTP_X_SIGNATURE'] ?? null, getenv('MEETHOUR_WEBHOOK_SECRET'));
} catch (\MeetHourApp\Exceptions\MeetHourException $e) {
    http_response_code(400);
    exit;
}

switch ($event['event_type']) {
    case Webhook::JOIN_MEETING:           /* $event['data'] */ break;
    case Webhook::EXIT_MEETING:           break;
    case Webhook::SAVE_MEETING_RECORDING: break;
}
http_response_code(200);
```

The signing secret is under **Developers > Webhook Setup** in the portal.

### Laravel

The service provider is discovered automatically. Add your credentials to `config/services.php` and type-hint the client:

```php
'meethour' => [
    'client_id' => env('MEETHOUR_CLIENT_ID'),
    'client_secret' => env('MEETHOUR_CLIENT_SECRET'),
],
```

```php
public function store(\MeetHourApp\Client\MeetHourClient $meethour) { /* ... */ }
```

## Methods

Every method is available on its group (`$client->meetings->cancelMeeting()`) and directly on the client (`$client->cancelMeeting()`). Each method's docblock lists its optional fields.

### `$client->auth`

| Method | Endpoint | Required fields |
|---|---|---|
| `login()` | `POST /oauth/token` | `client_id`, `client_secret`, `username`, `password` |
| `refreshToken()` | `POST /oauth/token` | `client_id`, `client_secret`, `refresh_token` |
| `forgotPassword()` | `POST /api/v1.2/forgotpassword` | `client_id`, `client_secret`, `email` |

### `$client->meetings`

| Method | Endpoint | Required fields |
|---|---|---|
| `generateJwt()` | `POST /api/v1.2/getjwt` | `meeting_id` |
| `upcomingMeetings()` | `POST /api/v1.2/meeting/upcomingmeetings` | – |
| `completedMeetings()` | `POST /api/v1.2/meeting/completedmeetings` | – |
| `missedMeetings()` | `POST /api/v1.2/meeting/missedmeetings` | – |
| `personalRoom()` | `POST /api/v1.2/meeting/personalroom` | – |
| `deleteMeeting()` | `POST /api/v1.2/meeting/deletemeeting` | `meeting_id` |
| `removeAttendee()` | `POST /api/v1.2/meeting/removeAttendeeMeeting` | `id` |
| `scheduleMeeting()` | `POST /api/v1.2/meeting/schedulemeeting` | `duration_hr`, `duration_min`, `meeting_date`, `meeting_meridiem`, `meeting_name`, `meeting_time`, `passcode`, `timezone` |
| `editMeeting()` | `POST /api/v1.2/meeting/editmeeting` | `duration_hr`, `duration_min`, `meeting_date`, `meeting_id`, `meeting_meridiem`, `meeting_time`, `timezone` |
| `viewMeeting()` | `POST /api/v1.2/meeting/viewmeeting` | `meeting_id` |
| `archiveMeeting()` | `POST /api/v1.2/meeting/archivemeeting` | `id` or `meeting_id` |
| `archivedMeetings()` | `POST /api/v1.2/meeting/archivmeetinglist` | – |
| `editPersonalMeeting()` | `POST /api/v1.2/meeting/editpersonal_meeting` | `id`, `meeting_description`, `meeting_id`, `meeting_name`, `meeting_password` |
| `cancelMeeting()` | `POST /api/v1.2/meeting/cancelmeeting` | `meeting_id` |
| `updateOccurrence()` | `POST /api/v1.2/meeting/update-occurrence` | `meeting_date`, `meeting_id`, `meeting_meridiem`, `meeting_time`, `occurrence_id`, `timezone` |
| `deleteOccurrence()` | `POST /api/v1.2/meeting/delete-meeting-occurrence` | – |
| `changeMeetingSubscription()` | `POST /api/v1.2/meeting/changeSubscription` | `meeting_id`, `subscription_id` |
| `addParticipants()` | `POST /api/v1.2/meeting/add-participants-to-meeting` | `meeting_id`, `participants` |

### `$client->account`

| Method | Endpoint | Required fields |
|---|---|---|
| `getUserDetailsFromToken()` | `GET /api/v1.2/userdetails` | – |
| `getDashboard()` | `POST /api/v1.2/customer/dashboard` | – |
| `changePassword()` | `POST /api/v1.2/customer/changepassword` | `connewpwd`, `cpwd`, `newpwd` |
| `editProfile()` | `POST /api/v1.2/customer/editprofile` | `email`, `mobile`, `name` |
| `getUserDetails()` | `POST /api/v1.2/customer/user_details` | – |
| `setThemeMode()` | `POST /api/v1.2/customer/theme_mode` | `theme_mode` |
| `getParallelMeetings()` | `POST /api/v1.2/customer/parallelmeeting` | – |
| `getCurrentSubscriptionFeatures()` | `POST /api/v1.2/customer/currentSubscriptionFeatures` | – |
| `convertToFreeAccount()` | `POST /api/v1.2/customer/convert_to_free_account` | – |
| `getAvailableFeatures()` | `POST /api/v1.2/customer/available_features` | – |
| `deleteAccount()` | `POST /api/v1.2/customer/delete_account` | `email` |
| `saveLanguagePreference()` | `POST /api/v1.2/customer/save_language_preference` | `language` |
| `getLanguages()` | `POST /api/v1.2/customer/getLanguages` | – |
| `saveVoiceClonePreference()` | `POST /api/v1.2/customer/saveVoiceClonepreference` | `voiceClone` |

### `$client->utility`

| Method | Endpoint | Required fields |
|---|---|---|
| `getCountries()` | `POST /api/v1.2/getCountrylist` | – |
| `getTimezones()` | `POST /api/v1.2/getTimezone` | – |

### `$client->contacts`

| Method | Endpoint | Required fields |
|---|---|---|
| `addContact()` | `POST /api/v1.2/customer/addcontact` | `email`, `firstname` |
| `editContact()` | `POST /api/v1.2/customer/editcontact` | `contact_id`, `email`, `firstname` |
| `deleteContact()` | `POST /api/v1.2/customer/deletecontact` | `contact_id` |
| `addGroup()` | `POST /api/v1.2/customer/addgroup` | `name` |
| `editGroup()` | `POST /api/v1.2/customer/editgroup` | `group_id`, `name` |
| `deleteGroup()` | `POST /api/v1.2/customer/deletegroup` | `group_id` |
| `listGroups()` | `POST /api/v1.2/customer/groups` | – |
| `listContacts()` | `POST /api/v1.2/customer/contacts` | – |
| `addContactToGroup()` | `POST /api/v1.2/customer/addcontacttogroup` | `contact_id`, `group_id` |
| `listGroupContacts()` | `POST /api/v1.2/customer/groupcontacts` | `group_id` |
| `searchContacts()` | `POST /api/v1.2/meeting/getContactSearch` | `search_string` |
| `addContactsToGroup()` | `POST /api/v1.2/customer/addmultiplecontactstogroup` | `contact_id`, `group_id` |
| `removeContactsFromGroup()` | `POST /api/v1.2/customer/removemultiplecontactsfromgroup` | `contact_id`, `group_id` |
| `importGroupContacts()` | `POST /api/v1.2/customer/importgroupcontacts` | `group_id` |
| `copyContacts()` | `POST /api/v1.2/customer/copymultiplecontacts` | – |
| `moveContacts()` | `POST /api/v1.2/customer/movemultiplecontacts` | – |
| `assignContacts()` | `POST /api/v1.2/customer/assign_contacts` | – |

### `$client->hosts`

| Method | Endpoint | Required fields |
|---|---|---|
| `addHost()` | `POST /api/v1.2/customer/addhost` | `subscription_id`, `usercontact_id` |
| `editHost()` | `POST /api/v1.2/customer/edithost` | `host_id`, `usercontact_id` |
| `deleteHost()` | `POST /api/v1.2/customer/deletehost` | `host_id` |
| `listHosts()` | `POST /api/v1.2/customer/hosts` | – |
| `listHostPermissions()` | `POST /api/v1.2/customer/hostpermissions` | – |
| `saveHostPermissions()` | `POST /api/v1.2/customer/savehostpermissions` | `host_id` |
| `getHostPermissions()` | `POST /api/v1.2/customer/gethostpermissions` | `host_id` |

### `$client->subscriptions`

| Method | Endpoint | Required fields |
|---|---|---|
| `mySubscription()` | `POST /api/v1.2/subscription/mysubscription` | – |
| `cancelSubscription()` | `POST /api/v1.2/subscription/cancelSubscription` | – |
| `resumeSubscription()` | `POST /api/v1.2/subscription/resumeSubscription` | – |
| `refundPreview()` | `POST /api/v1.2/subscription/refundPreview` | – |
| `pauseSubscription()` | `POST /api/v1.2/subscription/pauseSubscription` | `months` |
| `cancelScheduledChange()` | `POST /api/v1.2/subscription/cancelScheduledChange` | – |
| `updateLicenceQuantity()` | `POST /api/v1.2/subscription/updateLicenceQty` | – |
| `updateSubscription()` | `POST /api/v1.2/subscription/updateSubscription` | – |
| `listUserSubscriptions()` | `POST /api/v1.2/customer/list_user_subcriptions` | – |
| `switchSubscription()` | `POST /api/v1.2/customer/switch-subscription` | `subscription_id` |
| `defaultSubscriptionMeetingInvitation()` | `POST /api/v1.2/customer/default-subscription-meeting-invitation` | `subscription_id` |

### `$client->notifications`

| Method | Endpoint | Required fields |
|---|---|---|
| `saveNotificationSettings()` | `POST /api/v1.2/customer/notifications` | `email_notification`, `participant_notify_email`, `push_notification`, `sms_notification` |
| `notificationCentre()` | `POST /api/v1.2/customer/notification_centre` | – |
| `markNotificationsRead()` | `POST /api/v1.2/customer/notification_centre/read` | `ids` |
| `registerDevice()` | `POST /api/v1.2/customer/notification_centre/device` | `token` |

### `$client->storage`

| Method | Endpoint | Required fields |
|---|---|---|
| `saveLiveStreamSettings()` | `POST /api/v1.2/customer/savelivestreamsettings` | – |
| `saveDefaultLiveStreamSettings()` | `POST /api/v1.2/customer/default_livestream_settings` | – |
| `saveDropboxToken()` | `POST /api/v1.2/customer/savedropboxtoken` | `dropbox_token`, `expires`, `meeting_id`, `refresh_token` |
| `saveOneDriveToken()` | `POST /api/v1.2/customer/saveonedrivetoken` | `expires_in`, `meeting_id`, `onedrive_token`, `refresh_token` |
| `saveDefaultStorage()` | `POST /api/v1.2/customer/save_default_storage` | `default_recording_storage` |
| `oneDriveAuth()` | `POST /api/v1.2/customer/onedriveauth` | `code`, `code_verifier`, `grant_type`, `redirect_uri`, `refresh_token` |
| `logoutCloudProviders()` | `POST /api/v1.2/customer/logoutCloudProviders` | `provider` |

### `$client->recordings`

| Method | Endpoint | Required fields |
|---|---|---|
| `listRecordings()` | `POST /api/v1.2/customer/videorecordinglist` | – |
| `deleteRecording()` | `POST /api/v1.2/customer/deleterecording` | `recording_id` |
| `getRecording()` | `POST /api/v1.2/customer/getsinglerecording` | `recording_id` |
| `listTranscriptions()` | `POST /api/v1.2/customer/transcriptionslist` | – |
| `viewTranscription()` | `POST /api/v1.2/customer/viewtranscription` | `transcription_id` |
| `getTranscriptionQuota()` | `POST /api/v1.2/customer/transcriptionquota` | – |

### `$client->analytics`

| Method | Endpoint | Required fields |
|---|---|---|
| `listAnalytics()` | `POST /api/v1.2/customer/analytics` | – |
| `usageAnalytics()` | `POST /api/v1.2/customer/usage_analytics` | – |
| `meetingAnalytics()` | `POST /api/v1.2/customer/meeting_analytics` | `meeting_id` |
| `meetingFeedback()` | `POST /api/v1.2/customer/meeting_feedback` | – |
| `meetingAnalyticsV13()` | `POST /api/v1.3/customer/meeting_analytics` | `meeting_id` |

### `$client->webinars`

| Method | Endpoint | Required fields |
|---|---|---|
| `scheduleWebinar()` | `POST /api/v1.2/webinar/schedule` | `startAt`, `endAt` |
| `viewWebinar()` | `POST /api/v1.2/webinar/view` | `room` |
| `listWebinars()` | `POST /api/v1.2/webinar/list` | – |
| `deleteWebinar()` | `POST /api/v1.2/webinar/delete` | `room` |
| `webinarToken()` | `POST /api/v1.2/webinar/token` | `room` |
| `createRegistrant()` | `POST /api/v1.2/webinar/registrants/create` | `room`, `email`, `first_name` |
| `listRegistrants()` | `POST /api/v1.2/webinar/registrants/list` | `room` |
| `viewRegistration()` | `POST /api/v1.2/webinar/registration/view` | `room` or `meeting_id` |
| `updateRegistration()` | `POST /api/v1.2/webinar/registration/update` | `room` or `meeting_id`; optional `banner` file |
| `uploadRegistrationMedia()` | `POST /api/v1.2/webinar/registration/media` | `kind`, `file` |
| `viewRegistrant()` | `POST /api/v1.2/webinar/registrants/view` | `registrant_id` or `email` |
| `deleteRegistrants()` | `POST /api/v1.2/webinar/registrants/delete` | `registrant_id`, `email` or `registrant_ids` |
| `resendRegistrantEmail()` | `POST /api/v1.2/webinar/registrants/resend` | `registrant_id` or `email` |
| `importRegistrants()` | `POST /api/v1.2/webinar/registrants/import` | `registrants` and/or `contact_group_id` |
| `exportRegistrants()` | `POST /api/v1.2/webinar/registrants/export` | returns the CSV as a string |
| `listWebinarPayments()` | `POST /api/v1.2/webinar/payments/list` | – |
| `listParticipants()` | `POST /api/v1.2/webinar/participants/list` | – |
| `addParticipant()` | `POST /api/v1.2/webinar/participants/add` | `name`, `role` |
| `updateParticipant()` | `POST /api/v1.2/webinar/participants/update` | `participant_id` or `email` |
| `removeParticipant()` | `POST /api/v1.2/webinar/participants/remove` | `participant_id` or `email` |

Every webinar method takes the webinar as `room` or `meeting_id`. `scheduleWebinar()` also takes `registration` (the same settings as `updateRegistration()`, without price, reminders and banner) and `notify` (e-mail the people you add; default false).

Registration settings, a banner and a CSV export:

```php
use MeetHourApp\Client\Upload;

$client->webinars->updateRegistration([
    'meeting_id' => $meetingId,
    'mode' => 'page',                       // none, page or external (with external_url)
    'capacity' => 200,
    'closes_at' => '2027-01-10 09:00',
    'questions' => [['label' => 'Company', 'type' => 'text', 'required' => true]],
    'price' => ['amount' => 25, 'currency' => 'usd'],   // major units; null makes it free
    'reminders' => [1440, 60],              // minutes before the start
    'banner' => '/path/to/banner.png',      // or a resource, a PSR-7 stream, an SplFileInfo or an Upload
]);

$photo = $client->webinars->uploadRegistrationMedia([
    'meeting_id' => $meetingId, 'kind' => 'photo', 'file' => Upload::fromContents($bytes, 'speaker.jpg', 'image/jpeg'),
]);

$csv = $client->webinars->exportRegistrants(['meeting_id' => $meetingId]);   // string
```

A request with a file is sent as `multipart/form-data`. Nested fields go in bracket notation, `true`/`false` as `1`/`0`, and `null` or an empty list as an empty value, which the API reads as null. Without a file, the request is JSON as usual.

## Upgrading from 1.x (`MHApiService`)

`MHApiService` and the request classes in `MeetHourApp\Types` still work, so existing code doesn't need changes, except where it relied on a `null` result when the API couldn't be reached (that now throws, see below). What changed in 1.2.0:

- Errors no longer print to the page. On an HTTP error (4xx/5xx) the methods return the error body the API sent (`success`, `message`). If that body isn't JSON, you get an object with `success` = false, `status_code`, `message` and `body`.
- If the API can't be reached (DNS, timeout, connection refused), `MeetHourApp\Exceptions\MHApiException` is thrown. It extends `MeetHourException`. Call `MHApiService::throwOnHttpErrors(true)` once to get the exception for HTTP errors too, with `getStatusCode()` and `getResponseBody()`.
- `login()` and `getRefreshToken()` save the access token they receive. Pass `''` as the token to use it, or read and set it with `MHApiService::getAccessToken()` / `setAccessToken()` (for example from your session or cache). An explicit token always wins, and the saved one lasts for the current PHP request only.
- Requests time out after 30 seconds.
- `ScheduleMeeting` defaults to a one-hour duration (the API requires one). `ScheduleMeeting` and `EditMeeting` take an `$extra` array for any other field.
- With Composer, `vendor/meethour/php-sdk/src/autoload.php` is no longer needed.

New code should use `MeetHourClient`. Moving over is mostly a rename:

```php
// 1.x
$service = new MHApiService();
$login = $service->login(new Login($clientId, $secret, 'password', $user, $pass));
$service->upcomingMeetings($login->access_token, new UpcomingMeetings());

// 1.2
$client = new MeetHourClient(['client_id' => $clientId, 'client_secret' => $secret]);
$client->login(['username' => $user, 'password' => $pass]);
$client->meetings->upcomingMeetings();
```

`$service->client()` returns a `MeetHourClient` for the same base URL.

## Screenshots

The [plain PHP example](https://github.com/v-empower/MeetHour-Web-MobileSDKs/tree/master/Web/PHP/CorePHP) calls every endpoint through this SDK (sample data):

| Meetings | Schedule | Join |
|---|---|---|
| ![Meetings](https://raw.githubusercontent.com/v-empower/MeetHour-PHP-SDK/master/screenshots/meetings.png) | ![Schedule](https://raw.githubusercontent.com/v-empower/MeetHour-PHP-SDK/master/screenshots/schedule.png) | ![Join](https://raw.githubusercontent.com/v-empower/MeetHour-PHP-SDK/master/screenshots/join.png) |

## Development

```bash
composer install
composer test
```

`spec/endpoints.json` lists the API's public endpoints, and `tests/EndpointCoverageTest.php` fails if the SDK is missing one. `tests/LiveSmokeTest.php` calls the real API (it schedules a meeting and deletes it). It runs only when `MEETHOUR_CLIENT_ID`, `MEETHOUR_CLIENT_SECRET`, `MEETHOUR_USERNAME` and `MEETHOUR_PASSWORD` are set.

## License

Apache-2.0
