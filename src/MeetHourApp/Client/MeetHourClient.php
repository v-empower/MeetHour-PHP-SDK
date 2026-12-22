<?php

namespace MeetHourApp\Client;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\RequestOptions;
use MeetHourApp\Client\Resources\Account;
use MeetHourApp\Client\Resources\Analytics;
use MeetHourApp\Client\Resources\Auth;
use MeetHourApp\Client\Resources\Contacts;
use MeetHourApp\Client\Resources\Hosts;
use MeetHourApp\Client\Resources\Meetings;
use MeetHourApp\Client\Resources\Notifications;
use MeetHourApp\Client\Resources\Recordings;
use MeetHourApp\Client\Resources\Storage;
use MeetHourApp\Client\Resources\Subscriptions;
use MeetHourApp\Client\Resources\Utility;
use MeetHourApp\Client\Resources\Webinars;
use MeetHourApp\Exceptions\MeetHourApiException;
use MeetHourApp\Exceptions\MeetHourException;
use MeetHourApp\Exceptions\MeetHourNetworkException;
use MeetHourApp\Exceptions\MeetHourValidationException;
use Psr\Http\Message\ResponseInterface;

/**
 * Client for the Meet Hour REST API.
 *
 *     $client = new MeetHourClient([
 *         'client_id' => '...', 'client_secret' => '...',   // Portal > Developers
 *     ]);
 *     $client->login(['username' => 'you@example.com', 'password' => '...']);
 *     $meeting = $client->meetings->scheduleMeeting([...]);
 *
 * Every endpoint is a method of its group ($client->meetings->scheduleMeeting()) and of the client itself
 * ($client->scheduleMeeting()). Methods return the decoded JSON body as an array and throw a MeetHourException
 * subclass on any failure.
 *
 * @method array register(array|object $params = [], array $headers = []) POST register (Auth)
 * @method array socialLogin(array|object $params = [], array $headers = []) POST social_login (Auth)
 * @method array generateJwt(array|object $params = [], array $headers = []) POST getjwt (Meetings)
 * @method array forgotPassword(array|object $params = [], array $headers = []) POST forgotpassword (Auth)
 * @method array getUserDetailsFromToken(array|object $params = [], array $headers = []) GET userdetails (Account)
 * @method array getCountries(array|object $params = [], array $headers = []) POST getCountrylist (Utility)
 * @method array getTimezones(array|object $params = [], array $headers = []) POST getTimezone (Utility)
 * @method array getDashboard(array|object $params = [], array $headers = []) POST customer/dashboard (Account)
 * @method array changePassword(array|object $params = [], array $headers = []) POST customer/changepassword (Account)
 * @method array editProfile(array|object $params = [], array $headers = []) POST customer/editprofile (Account)
 * @method array addContact(array|object $params = [], array $headers = []) POST customer/addcontact (Contacts)
 * @method array editContact(array|object $params = [], array $headers = []) POST customer/editcontact (Contacts)
 * @method array deleteContact(array|object $params = [], array $headers = []) POST customer/deletecontact (Contacts)
 * @method array addGroup(array|object $params = [], array $headers = []) POST customer/addgroup (Contacts)
 * @method array editGroup(array|object $params = [], array $headers = []) POST customer/editgroup (Contacts)
 * @method array deleteGroup(array|object $params = [], array $headers = []) POST customer/deletegroup (Contacts)
 * @method array listGroups(array|object $params = [], array $headers = []) POST customer/groups (Contacts)
 * @method array listContacts(array|object $params = [], array $headers = []) POST customer/contacts (Contacts)
 * @method array addContactToGroup(array|object $params = [], array $headers = []) POST customer/addcontacttogroup (Contacts)
 * @method array listGroupContacts(array|object $params = [], array $headers = []) POST customer/groupcontacts (Contacts)
 * @method array addHost(array|object $params = [], array $headers = []) POST customer/addhost (Hosts)
 * @method array editHost(array|object $params = [], array $headers = []) POST customer/edithost (Hosts)
 * @method array deleteHost(array|object $params = [], array $headers = []) POST customer/deletehost (Hosts)
 * @method array listHosts(array|object $params = [], array $headers = []) POST customer/hosts (Hosts)
 * @method array listHostPermissions(array|object $params = [], array $headers = []) POST customer/hostpermissions (Hosts)
 * @method array saveHostPermissions(array|object $params = [], array $headers = []) POST customer/savehostpermissions (Hosts)
 * @method array getHostPermissions(array|object $params = [], array $headers = []) POST customer/gethostpermissions (Hosts)
 * @method array getUserDetails(array|object $params = [], array $headers = []) POST customer/user_details (Account)
 * @method array setThemeMode(array|object $params = [], array $headers = []) POST customer/theme_mode (Account)
 * @method array getParallelMeetings(array|object $params = [], array $headers = []) POST customer/parallelmeeting (Account)
 * @method array upcomingMeetings(array|object $params = [], array $headers = []) POST meeting/upcomingmeetings (Meetings)
 * @method array completedMeetings(array|object $params = [], array $headers = []) POST meeting/completedmeetings (Meetings)
 * @method array missedMeetings(array|object $params = [], array $headers = []) POST meeting/missedmeetings (Meetings)
 * @method array personalRoom(array|object $params = [], array $headers = []) POST meeting/personalroom (Meetings)
 * @method array deleteMeeting(array|object $params = [], array $headers = []) POST meeting/deletemeeting (Meetings)
 * @method array searchContacts(array|object $params = [], array $headers = []) POST meeting/getContactSearch (Contacts)
 * @method array removeAttendee(array|object $params = [], array $headers = []) POST meeting/removeAttendeeMeeting (Meetings)
 * @method array scheduleMeeting(array|object $params = [], array $headers = []) POST meeting/schedulemeeting (Meetings)
 * @method array editMeeting(array|object $params = [], array $headers = []) POST meeting/editmeeting (Meetings)
 * @method array viewMeeting(array|object $params = [], array $headers = []) POST meeting/viewmeeting (Meetings)
 * @method array mySubscription(array|object $params = [], array $headers = []) POST subscription/mysubscription (Subscriptions)
 * @method array cancelSubscription(array|object $params = [], array $headers = []) POST subscription/cancelSubscription (Subscriptions)
 * @method array resumeSubscription(array|object $params = [], array $headers = []) POST subscription/resumeSubscription (Subscriptions)
 * @method array refundPreview(array|object $params = [], array $headers = []) POST subscription/refundPreview (Subscriptions)
 * @method array pauseSubscription(array|object $params = [], array $headers = []) POST subscription/pauseSubscription (Subscriptions)
 * @method array cancelScheduledChange(array|object $params = [], array $headers = []) POST subscription/cancelScheduledChange (Subscriptions)
 * @method array updateLicenceQuantity(array|object $params = [], array $headers = []) POST subscription/updateLicenceQty (Subscriptions)
 * @method array updateSubscription(array|object $params = [], array $headers = []) POST subscription/updateSubscription (Subscriptions)
 * @method array totalParticipants(array|object $params = [], array $headers = []) POST meeting/totalparticipants (Meetings)
 * @method array getCurrentSubscriptionFeatures(array|object $params = [], array $headers = []) POST customer/currentSubscriptionFeatures (Account)
 * @method array saveNotificationSettings(array|object $params = [], array $headers = []) POST customer/notifications (Notifications)
 * @method array getRecordingSettings(array|object $params = [], array $headers = []) POST customer/recordsettings (Recordings)
 * @method array getLiveStreamSettings(array|object $params = [], array $headers = []) POST customer/livestreamsettings (Storage)
 * @method array saveLiveStreamSettings(array|object $params = [], array $headers = []) POST customer/savelivestreamsettings (Storage)
 * @method array saveDefaultLiveStreamSettings(array|object $params = [], array $headers = []) POST customer/default_livestream_settings (Storage)
 * @method array saveDropboxToken(array|object $params = [], array $headers = []) POST customer/savedropboxtoken (Storage)
 * @method array saveOneDriveToken(array|object $params = [], array $headers = []) POST customer/saveonedrivetoken (Storage)
 * @method array moderatorOptions(array|object $params = [], array $headers = []) POST meeting/moderatoroptions (Meetings)
 * @method array archiveMeeting(array|object $params = [], array $headers = []) POST meeting/archivemeeting (Meetings)
 * @method array archivedMeetings(array|object $params = [], array $headers = []) POST meeting/archivmeetinglist (Meetings)
 * @method array editPersonalMeeting(array|object $params = [], array $headers = []) POST meeting/editpersonal_meeting (Meetings)
 * @method array cancelMeeting(array|object $params = [], array $headers = []) POST meeting/cancelmeeting (Meetings)
 * @method array updateOccurrence(array|object $params = [], array $headers = []) POST meeting/update-occurrence (Meetings)
 * @method array deleteOccurrence(array|object $params = [], array $headers = []) POST meeting/delete-meeting-occurrence (Meetings)
 * @method array listRecordings(array|object $params = [], array $headers = []) POST customer/videorecordinglist (Recordings)
 * @method array deleteRecording(array|object $params = [], array $headers = []) POST customer/deleterecording (Recordings)
 * @method array convertToFreeAccount(array|object $params = [], array $headers = []) POST customer/convert_to_free_account (Account)
 * @method array saveDefaultStorage(array|object $params = [], array $headers = []) POST customer/save_default_storage (Storage)
 * @method array addContactsToGroup(array|object $params = [], array $headers = []) POST customer/addmultiplecontactstogroup (Contacts)
 * @method array removeContactsFromGroup(array|object $params = [], array $headers = []) POST customer/removemultiplecontactsfromgroup (Contacts)
 * @method array importGroupContacts(array|object $params = [], array $headers = []) POST customer/importgroupcontacts (Contacts)
 * @method array getAvailableFeatures(array|object $params = [], array $headers = []) POST customer/available_features (Account)
 * @method array deleteAccount(array|object $params = [], array $headers = []) POST customer/delete_account (Account)
 * @method array getRecording(array|object $params = [], array $headers = []) POST customer/getsinglerecording (Recordings)
 * @method array sendEmailVerification(array|object $params = [], array $headers = []) POST customer/sendemailverification (Account)
 * @method array sendSmsVerificationCode(array|object $params = [], array $headers = []) POST customer/sendsmsverificationcode (Account)
 * @method array verifySmsVerificationCode(array|object $params = [], array $headers = []) POST customer/verifysmsverificationcode (Account)
 * @method array listAnalytics(array|object $params = [], array $headers = []) POST customer/analytics (Analytics)
 * @method array notificationCentre(array|object $params = [], array $headers = []) POST customer/notification_centre (Notifications)
 * @method array markNotificationsRead(array|object $params = [], array $headers = []) POST customer/notification_centre/read (Notifications)
 * @method array registerDevice(array|object $params = [], array $headers = []) POST customer/notification_centre/device (Notifications)
 * @method array usageAnalytics(array|object $params = [], array $headers = []) POST customer/usage_analytics (Analytics)
 * @method array meetingAnalytics(array|object $params = [], array $headers = []) POST customer/meeting_analytics (Analytics)
 * @method array meetingFeedback(array|object $params = [], array $headers = []) POST customer/meeting_feedback (Analytics)
 * @method array getAllFeatures(array|object $params = [], array $headers = []) POST all-features (Utility)
 * @method array listTranscriptions(array|object $params = [], array $headers = []) POST customer/transcriptionslist (Recordings)
 * @method array viewTranscription(array|object $params = [], array $headers = []) POST customer/viewtranscription (Recordings)
 * @method array getTranscriptionQuota(array|object $params = [], array $headers = []) POST customer/transcriptionquota (Recordings)
 * @method array saveLanguagePreference(array|object $params = [], array $headers = []) POST customer/save_language_preference (Account)
 * @method array getLanguages(array|object $params = [], array $headers = []) POST customer/getLanguages (Account)
 * @method array listUserSubscriptions(array|object $params = [], array $headers = []) POST customer/list_user_subcriptions (Subscriptions)
 * @method array switchSubscription(array|object $params = [], array $headers = []) POST customer/switch-subscription (Subscriptions)
 * @method array changeMeetingSubscription(array|object $params = [], array $headers = []) POST meeting/changeSubscription (Meetings)
 * @method array defaultSubscriptionMeetingInvitation(array|object $params = [], array $headers = []) POST customer/default-subscription-meeting-invitation (Subscriptions)
 * @method array addParticipants(array|object $params = [], array $headers = []) POST meeting/add-participants-to-meeting (Meetings)
 * @method array copyContacts(array|object $params = [], array $headers = []) POST customer/copymultiplecontacts (Contacts)
 * @method array moveContacts(array|object $params = [], array $headers = []) POST customer/movemultiplecontacts (Contacts)
 * @method array assignContacts(array|object $params = [], array $headers = []) POST customer/assign_contacts (Contacts)
 * @method array oneDriveAuth(array|object $params = [], array $headers = []) POST customer/onedriveauth (Storage)
 * @method array logoutCloudProviders(array|object $params = [], array $headers = []) POST customer/logoutCloudProviders (Storage)
 * @method array saveVoiceClonePreference(array|object $params = [], array $headers = []) POST customer/saveVoiceClonepreference (Account)
 * @method array scheduleWebinar(array|object $params = [], array $headers = []) POST webinar/schedule (Webinars)
 * @method array viewWebinar(array|object $params = [], array $headers = []) POST webinar/view (Webinars)
 * @method array listWebinars(array|object $params = [], array $headers = []) POST webinar/list (Webinars)
 * @method array deleteWebinar(array|object $params = [], array $headers = []) POST webinar/delete (Webinars)
 * @method array webinarToken(array|object $params = [], array $headers = []) POST webinar/token (Webinars)
 * @method array createRegistrant(array|object $params = [], array $headers = []) POST webinar/registrants/create (Webinars)
 * @method array listRegistrants(array|object $params = [], array $headers = []) POST webinar/registrants/list (Webinars)
 * @method array meetingAnalyticsV13(array|object $params = [], array $headers = []) POST api/v1.3/customer/meeting_analytics (Analytics)
 */
class MeetHourClient
{
    public const VERSION = '1.2.0';
    public const DEFAULT_BASE_URL = 'https://api.meethour.io';

    /** @var Auth */
    public $auth;
    /** @var Account */
    public $account;
    /** @var Contacts */
    public $contacts;
    /** @var Hosts */
    public $hosts;
    /** @var Meetings */
    public $meetings;
    /** @var Recordings */
    public $recordings;
    /** @var Storage */
    public $storage;
    /** @var Analytics */
    public $analytics;
    /** @var Notifications */
    public $notifications;
    /** @var Subscriptions */
    public $subscriptions;
    /** @var Webinars */
    public $webinars;
    /** @var Utility */
    public $utility;

    /** @var string */
    private $baseUrl;
    /** @var string */
    private $apiVersion;
    /** @var float */
    private $timeout;
    /** @var string|null */
    private $accessToken;
    /** @var string|null */
    private $refreshTokenValue;
    /** @var string|null */
    private $clientId;
    /** @var string|null */
    private $clientSecret;
    /** @var bool */
    private $autoRefresh;
    /** @var string */
    private $userAgent;
    /** @var ClientInterface */
    private $http;

    /**
     * @param array{
     *     base_url?: string, api_version?: string, timeout?: float|int,
     *     access_token?: string, refresh_token?: string, client_id?: string, client_secret?: string,
     *     auto_refresh?: bool, user_agent?: string, http_client?: ClientInterface
     * } $options
     */
    public function __construct(array $options = [])
    {
        $this->baseUrl = rtrim(isset($options['base_url']) ? (string) $options['base_url'] : self::DEFAULT_BASE_URL, '/');
        $this->apiVersion = isset($options['api_version']) ? (string) $options['api_version'] : Endpoints::API_VERSION;
        $this->timeout = isset($options['timeout']) ? (float) $options['timeout'] : 30.0;
        $this->accessToken = isset($options['access_token']) ? (string) $options['access_token'] : null;
        $this->refreshTokenValue = isset($options['refresh_token']) ? (string) $options['refresh_token'] : null;
        $this->clientId = isset($options['client_id']) ? (string) $options['client_id'] : null;
        $this->clientSecret = isset($options['client_secret']) ? (string) $options['client_secret'] : null;
        $this->autoRefresh = isset($options['auto_refresh']) ? (bool) $options['auto_refresh'] : true;
        $this->userAgent = isset($options['user_agent']) ? (string) $options['user_agent'] : 'meethour-php-sdk/' . self::VERSION;
        $this->http = isset($options['http_client']) ? $options['http_client'] : new GuzzleClient();

        $this->auth = new Auth($this);
        $this->account = new Account($this);
        $this->contacts = new Contacts($this);
        $this->hosts = new Hosts($this);
        $this->meetings = new Meetings($this);
        $this->recordings = new Recordings($this);
        $this->storage = new Storage($this);
        $this->analytics = new Analytics($this);
        $this->notifications = new Notifications($this);
        $this->subscriptions = new Subscriptions($this);
        $this->webinars = new Webinars($this);
        $this->utility = new Utility($this);
    }

    /**
     * Any endpoint by name, flat on the client: $client->scheduleMeeting([...]).
     *
     * @param array<int, mixed> $arguments
     * @return array<string, mixed>
     */
    public function __call(string $name, array $arguments): array
    {
        if (!isset(Endpoints::ALL[$name])) {
            throw new \BadMethodCallException(sprintf('Call to undefined method %s::%s()', static::class, $name));
        }

        return $this->call($name, isset($arguments[0]) ? $arguments[0] : [], isset($arguments[1]) ? $arguments[1] : []);
    }

    public function getAccessToken(): ?string
    {
        return $this->accessToken;
    }

    public function setAccessToken(?string $accessToken): self
    {
        $this->accessToken = $accessToken;

        return $this;
    }

    public function getRefreshToken(): ?string
    {
        return $this->refreshTokenValue;
    }

    public function setRefreshToken(?string $refreshToken): self
    {
        $this->refreshTokenValue = $refreshToken;

        return $this;
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function getApiVersion(): string
    {
        return $this->apiVersion;
    }

    /**
     * Full URL of an endpoint.
     */
    public function url(string $endpoint, array $pathParams = []): string
    {
        $definition = $this->definition($endpoint);
        $path = $definition['path'];
        foreach ($pathParams as $key => $value) {
            $path = str_replace('{' . $key . '}', rawurlencode((string) $value), $path);
        }

        return $definition['versioned']
            ? $this->baseUrl . '/api/' . $this->apiVersion . '/' . $path
            : $this->baseUrl . '/' . $path;
    }

    /**
     * Calls an endpoint by its name in Endpoints::ALL. The typed methods on the groups all come here.
     *
     * login and refreshToken fill client_id/client_secret/grant_type from the client options when they're left
     * out, and keep the returned tokens on the client for the calls that follow.
     *
     * @param array<string, mixed>|object $params
     * @param array<string, string>       $headers
     * @return array<string, mixed>
     * @throws MeetHourException
     */
    public function call(string $endpoint, $params = [], array $headers = []): array
    {
        $definition = $this->definition($endpoint);
        $body = $this->normalizeParams($params);

        if ($endpoint === 'login' || $endpoint === 'refreshToken' || $endpoint === 'forgotPassword') {
            $body += array_filter(['client_id' => $this->clientId, 'client_secret' => $this->clientSecret], static function ($v) {
                return $v !== null && $v !== '';
            });
        }
        if ($endpoint === 'login') {
            $body += ['grant_type' => 'password'];
        } elseif ($endpoint === 'refreshToken') {
            $body += ['grant_type' => 'refresh_token'];
            if ($this->refreshTokenValue !== null) {
                $body += ['refresh_token' => $this->refreshTokenValue];
            }
        }

        $missing = [];
        foreach ($definition['required'] as $field) {
            if (!array_key_exists($field, $body) || $body[$field] === null || $body[$field] === '') {
                $missing[] = $field;
            }
        }
        if ($missing !== []) {
            throw new MeetHourValidationException($endpoint, $missing);
        }

        $pathParams = [];
        foreach ($this->pathParams($definition['path']) as $name) {
            $pathParams[$name] = isset($body[$name]) ? $body[$name] : '';
            unset($body[$name]);
        }

        try {
            $result = $this->send($endpoint, $definition, $body, $pathParams, $headers);
        } catch (MeetHourApiException $e) {
            if ($e->getStatus() === 401 && $definition['auth'] && $this->canRefresh()) {
                $this->call('refreshToken');
                $result = $this->send($endpoint, $definition, $body, $pathParams, $headers);
            } else {
                throw $e;
            }
        }

        if (($endpoint === 'login' || $endpoint === 'refreshToken') && isset($result['access_token'])) {
            $this->accessToken = (string) $result['access_token'];
            if (isset($result['refresh_token'])) {
                $this->refreshTokenValue = (string) $result['refresh_token'];
            }
        }

        return $result;
    }

    /**
     * Shortcut for $client->auth->login(): signs in with the account's email and password and keeps the tokens.
     *
     * @param array<string, mixed>|object $params username, password (and client_id/client_secret unless set on the client)
     * @return array<string, mixed>
     */
    public function login($params = []): array
    {
        return $this->call('login', $params);
    }

    /**
     * Shortcut for $client->auth->refreshToken(): swaps the refresh token for a new access token.
     *
     * @param array<string, mixed>|object $params
     * @return array<string, mixed>
     */
    public function refreshToken($params = []): array
    {
        return $this->call('refreshToken', $params);
    }

    /**
     * @return array{module: string, http: string, path: string, versioned: bool, auth: bool, required: string[], optional: string[]}
     */
    private function definition(string $endpoint): array
    {
        if (!isset(Endpoints::ALL[$endpoint])) {
            throw new MeetHourException(sprintf('Unknown Meet Hour endpoint "%s".', $endpoint));
        }

        return Endpoints::ALL[$endpoint];
    }

    private function canRefresh(): bool
    {
        return $this->autoRefresh && $this->refreshTokenValue !== null && $this->clientId !== null && $this->clientSecret !== null;
    }

    /** @return string[] */
    private function pathParams(string $path): array
    {
        preg_match_all('/\{(\w+)\}/', $path, $m);

        return $m[1];
    }

    /**
     * @param array<string, mixed>|object $params
     * @return array<string, mixed>
     */
    private function normalizeParams($params): array
    {
        if (is_array($params)) {
            return $params;
        }
        if (is_object($params)) {
            // The request classes in MeetHourApp\Types expose prepare(); other DTOs may use toArray() or JsonSerializable.
            if (method_exists($params, 'prepare')) {
                return (array) $params->prepare();
            }
            if (method_exists($params, 'toArray')) {
                return (array) $params->toArray();
            }
            if ($params instanceof \JsonSerializable) {
                return (array) $params->jsonSerialize();
            }

            return get_object_vars($params);
        }
        if ($params === null) {
            return [];
        }

        throw new MeetHourException('Request parameters must be an array or an object.');
    }

    /**
     * @param array<string, mixed> $definition
     * @param array<string, mixed> $body
     * @param array<string, mixed> $pathParams
     * @param array<string, string> $headers
     * @return array<string, mixed>
     */
    private function send(string $endpoint, array $definition, array $body, array $pathParams, array $headers): array
    {
        $requestHeaders = [
            'Accept' => 'application/json',
            'User-Agent' => $this->userAgent,
        ];
        if ($definition['auth'] && $this->accessToken !== null && $this->accessToken !== '') {
            $requestHeaders['Authorization'] = 'Bearer ' . $this->accessToken;
        }

        $options = [
            RequestOptions::HEADERS => array_merge($requestHeaders, $headers),
            RequestOptions::TIMEOUT => $this->timeout,
            RequestOptions::HTTP_ERRORS => false,
        ];
        if ($definition['http'] === 'GET') {
            if ($body !== []) {
                $options[RequestOptions::QUERY] = $body;
            }
        } else {
            // An empty JSON object, not [], so controllers that read $request->all() get an object.
            $options[RequestOptions::JSON] = $body === [] ? new \stdClass() : $body;
        }

        try {
            $response = $this->http->request($definition['http'], $this->url($endpoint, $pathParams), $options);
        } catch (GuzzleException $e) {
            throw new MeetHourNetworkException('Could not reach the Meet Hour API: ' . $e->getMessage(), 0, $e);
        }

        return $this->decode($response);
    }

    /**
     * @return array<string, mixed>
     */
    private function decode(ResponseInterface $response): array
    {
        $status = $response->getStatusCode();
        $raw = (string) $response->getBody();
        $decoded = $raw === '' ? [] : json_decode($raw, true);
        $body = is_array($decoded) ? $decoded : null;

        if ($status >= 400 || ($body !== null && array_key_exists('success', $body) && $body['success'] === false)) {
            throw new MeetHourApiException($status, $body, $raw);
        }
        if ($body === null) {
            throw new MeetHourApiException($status, null, $raw);
        }

        return $body;
    }
}
