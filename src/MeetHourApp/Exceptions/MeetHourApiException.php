<?php

namespace MeetHourApp\Exceptions;

/**
 * The API answered with an error: an HTTP status of 400 or more, or HTTP 200 with "success": false.
 */
class MeetHourApiException extends MeetHourException
{
    /** @var int HTTP status of the response. */
    private $status;

    /** @var int|string|null The "code" field of the response body, when there is one. */
    private $apiCode;

    /** @var array<string, mixed> Validation errors ("errors" field), keyed by field name. */
    private $errors;

    /** @var array<string, mixed>|null The decoded response body. */
    private $body;

    /** @var string The raw response body. */
    private $rawBody;

    /**
     * @param array<string, mixed>|null $body
     */
    public function __construct(int $status, ?array $body, string $rawBody, ?\Throwable $previous = null)
    {
        $this->status = $status;
        $this->body = $body;
        $this->rawBody = $rawBody;
        $this->apiCode = isset($body['code']) ? $body['code'] : null;
        $this->errors = isset($body['errors']) && is_array($body['errors']) ? $body['errors'] : [];

        $message = '';
        if (isset($body['message']) && is_string($body['message'])) {
            $message = $body['message'];
        } elseif (isset($body['error_description']) && is_string($body['error_description'])) {
            $message = $body['error_description']; // OAuth errors from /oauth/token
        } elseif (isset($body['error']) && is_string($body['error'])) {
            $message = $body['error'];
        }
        if ($message === '') {
            $message = 'Meet Hour API request failed with HTTP ' . $status;
        }

        parent::__construct($message, $status, $previous);
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    /** @return int|string|null */
    public function getApiCode()
    {
        return $this->apiCode;
    }

    /** @return array<string, mixed> */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /** @return array<string, mixed>|null */
    public function getBody(): ?array
    {
        return $this->body;
    }

    public function getRawBody(): string
    {
        return $this->rawBody;
    }
}
