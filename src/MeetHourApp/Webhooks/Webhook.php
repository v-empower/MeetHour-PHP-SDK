<?php

namespace MeetHourApp\Webhooks;

use MeetHourApp\Exceptions\MeetHourException;

/**
 * Verifies and reads the webhooks Meet Hour sends (Developers > Webhook Setup in the portal).
 *
 * Every request carries an X-Signature header: the HMAC-SHA256 (hex) of the raw JSON body, keyed with
 * the webhook's signing secret.
 *
 *     $raw = file_get_contents('php://input');
 *     if (!Webhook::verifySignature($raw, $_SERVER['HTTP_X_SIGNATURE'] ?? '', $signingSecret)) {
 *         http_response_code(400);
 *         exit;
 *     }
 *     $event = Webhook::parseEvent($raw); // ['event_type' => 'join_meeting', 'event_id' => ..., 'timestamp' => ..., 'data' => [...]]
 */
final class Webhook
{
    public const JOIN_MEETING = 'join_meeting';
    public const EXIT_MEETING = 'exit_meeting';
    public const SAVE_MEETING_RECORDING = 'save_meeting_recording';

    public const EVENT_TYPES = [self::JOIN_MEETING, self::EXIT_MEETING, self::SAVE_MEETING_RECORDING];

    /**
     * Whether $signature (the X-Signature header) matches the raw request body. Use the body exactly as received:
     * decoding and re-encoding it can change the bytes and break the match.
     */
    public static function verifySignature(string $rawBody, ?string $signature, string $signingSecret): bool
    {
        if ($signature === null || $signature === '' || $signingSecret === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $rawBody, $signingSecret);

        return hash_equals($expected, strtolower(trim($signature)));
    }

    /**
     * Decodes a webhook body into ['event_type', 'event_id', 'timestamp', 'data'].
     *
     * @return array{event_type: string, event_id: string|null, timestamp: string|null, data: array<string, mixed>}
     * @throws MeetHourException when the body is not a webhook payload.
     */
    public static function parseEvent(string $rawBody): array
    {
        $payload = json_decode($rawBody, true);
        if (!is_array($payload) || !isset($payload['event_type']) || !is_string($payload['event_type'])) {
            throw new MeetHourException('Not a Meet Hour webhook payload.');
        }

        return [
            'event_type' => $payload['event_type'],
            'event_id' => isset($payload['event_id']) ? (string) $payload['event_id'] : null,
            'timestamp' => isset($payload['timestamp']) ? (string) $payload['timestamp'] : null,
            'data' => isset($payload['data']) && is_array($payload['data']) ? $payload['data'] : [],
        ];
    }

    /**
     * Verifies the signature, then parses the body.
     *
     * @return array{event_type: string, event_id: string|null, timestamp: string|null, data: array<string, mixed>}
     * @throws MeetHourException when the signature does not match or the body is not a webhook payload.
     */
    public static function constructEvent(string $rawBody, ?string $signature, string $signingSecret): array
    {
        if (!self::verifySignature($rawBody, $signature, $signingSecret)) {
            throw new MeetHourException('Webhook signature does not match.');
        }

        return self::parseEvent($rawBody);
    }
}
