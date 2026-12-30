<?php
namespace MeetHourApp\Services;

use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;
use \GuzzleHttp\Exception\GuzzleException;
use \GuzzleHttp\RequestOptions;
use MeetHourApp\Exceptions\MHApiException;
use MeetHourApp\Types\ScheduleMeeting;
use MeetHourApp\Types\AddContact;
use MeetHourApp\Types\DeleteContact;
use MeetHourApp\Types\ArchiveMeeting;
use MeetHourApp\Types\DeleteMeeting;
use MeetHourApp\Types\CompletedMeetings;
use MeetHourApp\Types\ContactsList;
use MeetHourApp\Types\EditContact;
use MeetHourApp\Types\EditMeeting;
use MeetHourApp\Types\GenerateJwt;
use MeetHourApp\Types\Login;
use MeetHourApp\Types\MissedMeetings;
use MeetHourApp\Types\GetSingleRecording;
use MeetHourApp\Types\DeleteRecording;
use MeetHourApp\Types\RecordingsList;
use MeetHourApp\Types\RefreshToken;
use MeetHourApp\Types\UpcomingMeetings;
use MeetHourApp\Types\ViewMeeting;
use MeetHourApp\Client\MeetHourClient;

/**
 * The original static-style service, kept so existing code keeps working.
 *
 * @deprecated since 1.2.0: use MeetHourApp\Client\MeetHourClient, which covers every v1.2 endpoint, keeps its base
 *             URL and tokens per instance and throws MeetHourException subclasses on errors.
 */
class MHApiService {
    private static $BASE_URL = 'https://api.meethour.io';
    private const API_VERSION = 'v1.2';

    private $httpClient ;

    /** @var string|null Access token from the last successful login() or getRefreshToken() call. */
    private static $accessToken = null;

    /** @var bool When true, HTTP error responses throw MHApiException instead of being returned. */
    private static $throwOnHttpErrors = false;

    /** @var callable|null Optional Guzzle handler (used by the tests to mock the API). */
    private static $httpHandler = null;

    public function __construct($baseUrl = 'https://api.meethour.io') {
        self::$BASE_URL = $baseUrl;
        $this->httpClient = new Client([
            'base_uri' => self::$BASE_URL
        ]);
    }

    /**
     * getAccessToken(): The access token saved by the last successful login() or getRefreshToken() call.
     * Methods called with an empty token ('') use this saved token.
     * @return string|null
     */
    public static function getAccessToken(): ?string {
        return self::$accessToken;
    }

    /**
     * setAccessToken(): Save an access token (for example one kept in your session or cache)
     * so that methods called with an empty token ('') use it.
     */
    public static function setAccessToken(?string $token): void {
        self::$accessToken = ($token === '') ? null : $token;
    }

    /**
     * throwOnHttpErrors(): By default an HTTP error response (4xx / 5xx) is returned as the decoded
     * error body (for example an object with success = false and message). Pass true to throw
     * MHApiException instead.
     */
    public static function throwOnHttpErrors(bool $throw = true): void {
        self::$throwOnHttpErrors = $throw;
    }

    /**
     * setHttpHandler(): Use a custom Guzzle handler, for example a MockHandler in tests. Pass null to reset.
     */
    public static function setHttpHandler(?callable $handler): void {
        self::$httpHandler = $handler;
    }

    private static function apiEndpointUrl(string $endpoint): string {
        switch ($endpoint) {
            case 'login':
                return self::$BASE_URL . '/oauth/token';
            case 'add_contact':
                return self::$BASE_URL . '/api/' . self::API_VERSION . '/customer/addcontact';
            case 'delete_contact':
                return self::$BASE_URL . '/api/' . self::API_VERSION . '/customer/deletecontact';
            case 'contacts_list':
                return self::$BASE_URL . '/api/' . self::API_VERSION . '/customer/contacts';
            case 'schedule_meeting':
                return self::$BASE_URL . '/api/' . self::API_VERSION . '/meeting/schedulemeeting';
            case 'delete_meeting':
                return self::$BASE_URL . '/api/' . self::API_VERSION . '/meeting/deletemeeting';
            case 'get_jwt':
                return self::$BASE_URL . '/api/' . self::API_VERSION . '/getjwt';
            case 'upcoming_meeting':
                return self::$BASE_URL . '/api/' . self::API_VERSION . '/meeting/upcomingmeetings';
            case 'timezone':
                return self::$BASE_URL . '/api/' . self::API_VERSION . '/getTimezone';
            case 'get_single_recording':
                return self::$BASE_URL . '/api/' . self::API_VERSION . '/customer/getsinglerecording';
            case 'delete_recording':
                return self::$BASE_URL . '/api/' . self::API_VERSION . '/customer/deleterecording';
            case 'recordings_list':
                return self::$BASE_URL . '/api/' . self::API_VERSION . '/customer/videorecordinglist';
            case 'edit_meeting':
                return self::$BASE_URL . '/api/' . self::API_VERSION . '/meeting/editmeeting';
            case 'edit_contact':
                return self::$BASE_URL . '/api/' . self::API_VERSION . '/customer/editcontact';
            case 'view_meeting':
                return self::$BASE_URL . '/api/' . self::API_VERSION . '/meeting/viewmeeting';
            case 'archive_meeting':
                return self::$BASE_URL . '/api/' . self::API_VERSION . '/meeting/archivemeeting';
            case 'missed_meetings':
                return self::$BASE_URL . '/api/' . self::API_VERSION . '/meeting/missedmeetings';
            case 'completed_meetings':
                return self::$BASE_URL . '/api/' . self::API_VERSION . '/meeting/completedmeetings';
            case 'user_details':
                return self::$BASE_URL . '/api/' . self::API_VERSION . '/customer/user_details';
            case 'refresh_token':
                return self::$BASE_URL . '/oauth/token';
            default:
                throw new \Exception('Invalid endpoint');
        }
    }

    private static function substitutePathParameter(string $url, array $pathParam = []): string {
        foreach ($pathParam as $item) {
            $url = str_replace('{' . $item['key'] . '}', $item['value'] ?? '', $url);
        }

        return $url;
    }

    private static function getHeaders(string $token,  array $additional_headers=[]): array {

        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'User-Agent' => 'meethour-php-sdk/' . MeetHourClient::VERSION,
        ];
        if ($token !== '') {
            $headers['Authorization'] = 'Bearer ' . $token;
        }

        if(isset($additional_headers) && is_array($additional_headers) && count($additional_headers)>0) {
            foreach($additional_headers as $key => $value)
            {
                $headers[$key] = $value;
            }
        }
        
        return $headers;
    }

    /**
     * postFetch(): POSTs a request and returns the decoded JSON body (stdClass), error responses included, so callers
     * can read success/message. Nothing is printed. Requests time out after 30 seconds.
     *
     * @param string $token      access token; '' uses the token saved by login() / getRefreshToken(), if any.
     * @param string $endpoint   endpoint type.
     * @param array  $body       API call body.
     * @param array  $pathParam  path parameters.
     * @return mixed response data that we get from API. For an HTTP error (4xx / 5xx) this is the decoded
     *               error body (or an object with success = false, status_code and message when the body is
     *               not JSON), unless throwOnHttpErrors(true) was called.
     * @throws MHApiException when the API cannot be reached, or on an HTTP error after throwOnHttpErrors(true).
     */
    private static function postFetch(string $token, string $endpoint, array $body, array $pathParam = [], array $additional_headers = [], bool $useSavedToken = true) {
        $constructedUrl = self::substitutePathParameter(
            self::apiEndpointUrl($endpoint),
            $pathParam
        );
        if ($token === '' && $useSavedToken && self::$accessToken !== null) {
            $token = self::$accessToken;
        }
        $clientOptions = [];
        if (self::$httpHandler !== null) {
            $clientOptions['handler'] = HandlerStack::create(self::$httpHandler);
        }
        try {
            $client = new Client($clientOptions);
            $response = $client->post($constructedUrl, [
                'headers' => self::getHeaders($token, $additional_headers),
                'json' => $body === [] ? new \stdClass() : $body,
                'timeout' => 30,
                'http_errors' => false,
            ]);
        } catch (GuzzleException $error) {
            throw new MHApiException('Meet Hour API request failed: ' . $error->getMessage(), null, null, $error);
        }

        $statusCode = $response->getStatusCode();
        $rawBody = (string) $response->getBody();
        $decoded = json_decode($rawBody);

        if ($statusCode >= 400) {
            if (self::$throwOnHttpErrors) {
                $message = (is_object($decoded) && isset($decoded->message) && is_string($decoded->message))
                    ? $decoded->message
                    : 'HTTP ' . $statusCode . ' ' . $response->getReasonPhrase();
                throw new MHApiException('Meet Hour API error: ' . $message, $statusCode, $decoded ?? $rawBody);
            }
            if ($decoded === null) {
                return (object) [
                    'success' => false,
                    'status_code' => $statusCode,
                    'message' => 'HTTP ' . $statusCode . ' ' . $response->getReasonPhrase(),
                    'body' => $rawBody,
                ];
            }
        }
        return $decoded;
    }

    private static function saveAccessToken($response) {
        if (is_object($response) && isset($response->access_token) && is_string($response->access_token) && $response->access_token !== '') {
            self::$accessToken = $response->access_token;
        }
        return $response;
    }

    /**
     * A MeetHourClient for the same API base URL: the full API (every v1.2 endpoint), per-instance tokens and
     * exceptions instead of null results.
     */
    public function client(array $options = []): MeetHourClient {
        return new MeetHourClient($options + ['base_url' => self::$BASE_URL]);
    }

    /**
     * login(): To authenticate and login to get access token
     * @param Login $loginObject Grant Type. Accepts "password"
     * @return mixed response data that we get from API. On success the access token is also saved
     *               (see getAccessToken()), so later calls can pass '' as the token.
     */
    public function login(Login $loginObject) {
        $body = $loginObject->prepare();
        return self::saveAccessToken(self::postFetch('', 'login', $body, [], [], false));
    }

    /**
     * getRefreshToken(): To get new token from refresh token
     * @param string $token access token to make API calls.
     * @param RefreshToken $refreshTokenObject API call body.
     * @return mixed response data that we get from API.
     */
    public static function getRefreshToken(string $token, RefreshToken $refreshTokenObject, array $additional_headers=[]) {
        $body = $refreshTokenObject->prepare();
        return self::saveAccessToken(self::postFetch($token, 'refresh_token', $body, [], $additional_headers));
    }

    /**
     * userDetails(): For making Post HTTP Methods via Guzzle.
     * @param string $token access token to make API calls.
     * @return mixed response data that we get from API.
     */
    public static function userDetails(string $token, array $additional_headers=[]) {
        return self::postFetch($token, 'user_details', [], [], $additional_headers);
    }

     /**
     * generateJwt() : JWT is needed to join the meeting with user information. Usually used if Moderator is joining.
     * @param string $token - access token to make API calls.
     * @param GenerateJwt $generateJwtObject - API call body.
     * @return mixed response data that we get from API.
     */
    public static function generateJwt($token, GenerateJwt $generateJwtObject, array $additional_headers=[]) {
        $body = $generateJwtObject->prepare();
        return self::postFetch($token, 'get_jwt', $body, [], $additional_headers);
    }

    /**
     * addContact() : To add contact in Meet Hour Database.
     * @param string $token - access token to make API calls.
     * @param AddContact $addContactObject - API call body.
     * @return mixed response data that we get from API.
     */
    public static function addContact($token, AddContact $addContactObject, array $additional_headers=[]) {
        $body = $addContactObject->prepare();
        return self::postFetch($token, 'add_contact', $body, [], $additional_headers);
    }

    /**
     * deleteContact() : To delete contact in Meet Hour Database.
     * @param string $token - access token to make API calls.
     * @param DeleteContact $deleteContactObject - API call body.
     * @return mixed response data that we get from API.
     */
    public static function deleteContact($token, DeleteContact $deleteContactObject, array $additional_headers=[]) {
        $body = $deleteContactObject->prepare();
        return self::postFetch($token, 'delete_contact', $body, [], $additional_headers);
    }

    /**
     * timezone() : To get all the timezones used in Meet Hour while Meeting is being Scheduled.
     * @param string $token - access token to make API calls.
     * @return mixed response data that we get from API.
     */
    public static function timezone($token, array $additional_headers=[]) {
        return self::postFetch($token, 'timezone', [], [], $additional_headers);
    }

    /**
     * contactsList() : To get all the contacts available on Meet Hour account.
     * @param string $token - access token to make API calls.
     * @param ContactsList $contactsListObject - API call body.
     * @return mixed response data that we get from API.
     */
    public static function contactsList($token, ContactsList $contactsListObject, array $additional_headers=[]) {
        $body = $contactsListObject->prepare();
        return self::postFetch($token, 'contacts_list', $body, [], $additional_headers);
    }

    /**
     * editContact() : To edit a specific contact.
     * @param string $token - access token to make API calls.
     * @param EditContact $editContactObject - API call body.
     * @return mixed response data that we get from API.
     */
    public static function editContact($token, EditContact $editContactObject, array $additional_headers=[]) {
        $body = $editContactObject->prepare();
        return self::postFetch($token, 'edit_contact', $body, [], $additional_headers);
    }

    
    /**
     * scheduleMeeting() : Function to hit a Schedule Meeting API.
     * @param string $token - access token to make API calls.
     * @param ScheduleMeeting $scheduleMeetingObject - API call body.
     * @return mixed response data that we get from API.
     */
    public static function scheduleMeeting($token, ScheduleMeeting $scheduleMeetingObject, array $additional_headers=[])
    {
        $body = $scheduleMeetingObject->prepare();
        return self::postFetch($token, 'schedule_meeting', $body, [], $additional_headers);
    }

    /**
     * deleteMeeting() : To delete a meeting from Meet Hour Database.
     * @param string $token - access token to make API calls.
     * @param DeleteMeeting $deleteMeetingObject - API call body.
     * @return mixed response data that we get from API.
     */
    public static function deleteMeeting($token, DeleteMeeting $deleteMeetingObject, array $additional_headers=[])
    {
        $body = $deleteMeetingObject->prepare();
        return self::postFetch($token, 'delete_meeting', $body, [], $additional_headers);
    }

    /**
     * upcomingMeetings() : Function to hit a Schedule Meeting API.
     * @param string $token - access token to make API calls.
     * @param UpcomingMeetings $upcomingMeetingsObject - API call body.
     * @return mixed response data that we get from API.
     */
    public static function upcomingMeetings($token, UpcomingMeetings $upcomingMeetingsObject, array $additional_headers=[])
    {
        $body = $upcomingMeetingsObject->prepare();
        return self::postFetch($token, 'upcoming_meeting', $body, [], $additional_headers);
    }

    /**
     * archiveMeeting() : To get archive Meeting
     * @param string $token - access token to make API calls.
     * @param ArchiveMeeting $archiveMeeting - API call body.
     * @return mixed response data that we get from API.
     */
    public static function archiveMeeting($token, ArchiveMeeting $archiveMeeting, array $additional_headers=[])
    {
        $body = $archiveMeeting->prepare();
        return self::postFetch($token, 'archive_meeting', $body, [], $additional_headers);
    }

    /**
     * missedMeetings() : To get all the Missed Meeting.
     * @param string $token - access token to make API calls.
     * @param MissedMeetings $missedMeetingsObject - API call body.
     * @return mixed response data that we get from API.
     */
    public static function missedMeetings($token, MissedMeetings $missedMeetingsObject, array $additional_headers=[])
    {
        $body = $missedMeetingsObject->prepare();
        return self::postFetch($token, 'missed_meetings', $body, [], $additional_headers);
    }

    /**
     * completedMeetings() : To get all the Completed Meetings.
     * @param string $token - access token to make API calls.
     * @param CompletedMeetings $completedMeetings - API call body.
     * @return mixed respos$e data that we get from API.
     */
    public static function completedMeetings($token, CompletedMeetings $completedMeetings, array $additional_headers=[])
    {
        $body = $completedMeetings->prepare();
        return self::postFetch($token, 'completed_meetings', $body, [], $additional_headers);
    }

  /**
 * editMeeting() : To Edit a specific meeting.
 * @param string $token - access token to make API calls.
 * @param EditMeeting $editMeetingObject - API call body.
 * @return mixed response data that we get from API.
 */
    public static function editMeeting($token, EditMeeting $editMeetingObject, array $additional_headers=[]) {
        $body = $editMeetingObject->prepare();
        return self::postFetch($token, 'edit_meeting', $body, [], $additional_headers);
    }

    /**
 * viewMeeting() : To get information of specific meeting.
 * @param string $token - access token to make API calls.
 * @param ViewMeeting $viewMeetingObject - API call body.
 * @return mixed response data that we get from API.
 */
public static function viewMeeting(string $token, ViewMeeting $viewMeetingObject, array $additional_headers=[]) {
        $body = $viewMeetingObject->prepare();
        return self::postFetch($token, 'view_meeting', $body, [], $additional_headers);
    }

    /**
 * recordingsList() : To get all the recording list.
 * @param string $token - access token to make API calls.
 * @param RecordingsList $recordingsListObject - API call body.
 * @return mixed response data that we get from API.
 */
public static function recordingsList(string $token, RecordingsList $recordingsListObject, array $additional_headers=[]) {
        $body = $recordingsListObject->prepare();
        return self::postFetch($token, 'recordings_list', $body, [], $additional_headers);
    }

        /**
     * getSingleRecording() : To get single recording from Meet Hour Database.
     * @param string $token - access token to make API calls.
     * @param GetSingleRecording $getSingleRecordingObject - API call body.
     * @return mixed response data that we get from API.
     */
    public static function getSingleRecording($token, GetSingleRecording $getSingleRecordingObject, array $additional_headers=[]) {
        $body = $getSingleRecordingObject->prepare();
        return self::postFetch($token, 'get_single_recording', $body, [], $additional_headers);
    }

/**
     * deleteRecording() : To delete recording from Meet Hour Database.
     * @param string $token - access token to make API calls.
     * @param DeleteRecording $deleteRecordingObject - API call body.
     * @return mixed response data that we get from API.
     */
    public static function deleteRecording($token, DeleteRecording $deleteRecordingObject, array $additional_headers=[]) {
        $body = $deleteRecordingObject->prepare();
        return self::postFetch($token, 'delete_recording', $body, [], $additional_headers);
    }
}
