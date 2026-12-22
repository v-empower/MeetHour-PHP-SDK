<?php

namespace MeetHourApp\Client\Resources;

/**
 * Sign-in, token refresh and account sign-up.
 *
 * Generated from spec/endpoints.json.
 */
final class Auth extends AbstractResource
{
    /**
     * POST /oauth/token
     *
     * Required: client_id, client_secret, username, password.
     * Optional: grant_type, scope.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function login($params = [], array $headers = []): array
    {
        return $this->client->call('login', $params, $headers);
    }

    /**
     * POST /oauth/token
     *
     * Required: client_id, client_secret, refresh_token.
     * Optional: grant_type, scope.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function refreshToken($params = [], array $headers = []): array
    {
        return $this->client->call('refreshToken', $params, $headers);
    }

    /**
     * POST /api/{version}/register
     *
     * Required: country, country_code, email, mobile, name, password, timezone.
     * Optional: data, device_token, device_type, strip_details, subscription.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function register($params = [], array $headers = []): array
    {
        return $this->client->call('register', $params, $headers);
    }

    /**
     * POST /api/{version}/social_login
     *
     * Required: device_token, device_type, email, login_by, name, social_unique_id.
     * Optional: country, country_code, data, mobile, strip_details, subscription, timezone.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function socialLogin($params = [], array $headers = []): array
    {
        return $this->client->call('socialLogin', $params, $headers);
    }

    /**
     * POST /api/{version}/forgotpassword
     *
     * Required: client_id, client_secret, email.
     *
     * @param array<string, mixed>|object $params  An array, or a request object with prepare()/toArray()/jsonSerialize().
     * @param array<string, string>        $headers Extra HTTP headers.
     * @return array<string, mixed>
     * @throws \MeetHourApp\Exceptions\MeetHourException
     */
    public function forgotPassword($params = [], array $headers = []): array
    {
        return $this->client->call('forgotPassword', $params, $headers);
    }
}
