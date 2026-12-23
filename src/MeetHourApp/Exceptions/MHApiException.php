<?php
namespace MeetHourApp\Exceptions;

/**
 * Thrown when a Meet Hour API call cannot be completed: the server could not be reached,
 * or (after MHApiService::throwOnHttpErrors(true)) the API answered with an HTTP error.
 * It extends MeetHourException (a RuntimeException), so one catch block covers both APIs.
 */
class MHApiException extends MeetHourException {
    /** @var int|null HTTP status code, or null when no response was received. */
    private $statusCode;

    /** @var mixed Decoded JSON body of the error response, or the raw body when it is not JSON. */
    private $responseBody;

    public function __construct(string $message, ?int $statusCode = null, $responseBody = null, ?\Throwable $previous = null) {
        parent::__construct($message, $statusCode ?? 0, $previous);
        $this->statusCode = $statusCode;
        $this->responseBody = $responseBody;
    }

    public function getStatusCode(): ?int {
        return $this->statusCode;
    }

    public function getResponseBody() {
        return $this->responseBody;
    }
}
