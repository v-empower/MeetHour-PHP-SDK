<?php

namespace MeetHourApp\Client\Resources;

/**
 * The signed-in account: profile, password, preferences, verification and plan features.
 *
 * Generated from spec/endpoints.json.
 */
final class Account extends AbstractResource
{
    /**
     * GET /api/{version}/userdetails
     *
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function getUserDetailsFromToken($params = [], array $headers = []): array
    {
        return $this->client->call('getUserDetailsFromToken', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/dashboard
     *
     * Optional: filter_by_subscription_id, isEmailVerified, isEnabledForEmailVerification,
     *   isEnabledForSmsVerification, isEnabledForVerification, isSMSVerified,
     *   isSkipEnabledForEmailVerification, isSkipEnabledForSmsVerification,
     *   isSkipEnabledForVerification, max_livestreams_allowed, notifications_count,
     *   personal_meeting, summary_report, total_user_contacts, total_user_recordings.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function getDashboard($params = [], array $headers = []): array
    {
        return $this->client->call('getDashboard', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/changepassword
     *
     * Required: connewpwd, cpwd, newpwd.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function changePassword($params = [], array $headers = []): array
    {
        return $this->client->call('changePassword', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/editprofile
     *
     * Required: email, mobile, name.
     * Optional: country, country_code, gender, organization, picture, timezone.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function editProfile($params = [], array $headers = []): array
    {
        return $this->client->call('editProfile', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/user_details
     *
     * Optional: client_subscription_id, current_client_id, meeting_id, strip_details, subscription.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function getUserDetails($params = [], array $headers = []): array
    {
        return $this->client->call('getUserDetails', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/theme_mode
     *
     * Required: theme_mode.
     * Optional: data.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function setThemeMode($params = [], array $headers = []): array
    {
        return $this->client->call('setThemeMode', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/parallelmeeting
     *
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function getParallelMeetings($params = [], array $headers = []): array
    {
        return $this->client->call('getParallelMeetings', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/currentSubscriptionFeatures
     *
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function getCurrentSubscriptionFeatures($params = [], array $headers = []): array
    {
        return $this->client->call('getCurrentSubscriptionFeatures', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/convert_to_free_account
     *
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function convertToFreeAccount($params = [], array $headers = []): array
    {
        return $this->client->call('convertToFreeAccount', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/available_features
     *
     * Optional: subscription_id.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function getAvailableFeatures($params = [], array $headers = []): array
    {
        return $this->client->call('getAvailableFeatures', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/delete_account
     *
     * Required: email.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function deleteAccount($params = [], array $headers = []): array
    {
        return $this->client->call('deleteAccount', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/sendemailverification
     *
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function sendEmailVerification($params = [], array $headers = []): array
    {
        return $this->client->call('sendEmailVerification', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/sendsmsverificationcode
     *
     * Required: country_code, mobile.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function sendSmsVerificationCode($params = [], array $headers = []): array
    {
        return $this->client->call('sendSmsVerificationCode', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/verifysmsverificationcode
     *
     * Required: verification_code.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function verifySmsVerificationCode($params = [], array $headers = []): array
    {
        return $this->client->call('verifySmsVerificationCode', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/save_language_preference
     *
     * Required: language.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function saveLanguagePreference($params = [], array $headers = []): array
    {
        return $this->client->call('saveLanguagePreference', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/getLanguages
     *
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function getLanguages($params = [], array $headers = []): array
    {
        return $this->client->call('getLanguages', $params, $headers);
    }

    /**
     * POST /api/{version}/customer/saveVoiceClonepreference
     *
     * Required: voiceClone.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function saveVoiceClonePreference($params = [], array $headers = []): array
    {
        return $this->client->call('saveVoiceClonePreference', $params, $headers);
    }
}
