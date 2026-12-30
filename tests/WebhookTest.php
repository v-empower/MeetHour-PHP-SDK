<?php

namespace MeetHourApp\Tests;

use MeetHourApp\Exceptions\MeetHourException;
use MeetHourApp\Webhooks\Webhook;
use PHPUnit\Framework\TestCase;

final class WebhookTest extends TestCase
{
    private const SECRET = 'whsec_test';

    private function payload(): string
    {
        // Encoded the way the API encodes it (json_encode of the payload array).
        return json_encode([
            'event_type' => 'join_meeting',
            'event_id' => 'evt_1',
            'timestamp' => '2026-12-22T10:00:00Z',
            'data' => ['meeting_id' => 'MH123', 'name' => 'Ana'],
        ]);
    }

    public function testValidSignatureIsAccepted(): void
    {
        $raw = $this->payload();
        $signature = hash_hmac('sha256', $raw, self::SECRET);
        $this->assertTrue(Webhook::verifySignature($raw, $signature, self::SECRET));
        $this->assertTrue(Webhook::verifySignature($raw, strtoupper($signature), self::SECRET));
    }

    public function testTamperedBodyOrWrongSecretIsRejected(): void
    {
        $raw = $this->payload();
        $signature = hash_hmac('sha256', $raw, self::SECRET);
        $this->assertFalse(Webhook::verifySignature($raw . ' ', $signature, self::SECRET));
        $this->assertFalse(Webhook::verifySignature($raw, $signature, 'other'));
        $this->assertFalse(Webhook::verifySignature($raw, null, self::SECRET));
        $this->assertFalse(Webhook::verifySignature($raw, $signature, ''));
    }

    public function testConstructEventParsesAVerifiedPayload(): void
    {
        $raw = $this->payload();
        $event = Webhook::constructEvent($raw, hash_hmac('sha256', $raw, self::SECRET), self::SECRET);
        $this->assertSame(Webhook::JOIN_MEETING, $event['event_type']);
        $this->assertSame('evt_1', $event['event_id']);
        $this->assertSame('MH123', $event['data']['meeting_id']);
    }

    public function testConstructEventRejectsABadSignature(): void
    {
        $this->expectException(MeetHourException::class);
        Webhook::constructEvent($this->payload(), 'bad', self::SECRET);
    }

    public function testParseEventRejectsOtherJson(): void
    {
        $this->expectException(MeetHourException::class);
        Webhook::parseEvent('{"hello":"world"}');
    }
}
