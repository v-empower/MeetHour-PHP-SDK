<?php

use MeetHourApp\Types\EditMeeting;
use MeetHourApp\Types\ScheduleMeeting;
use PHPUnit\Framework\TestCase;

/** video_quality ("auto", "1080", "2160" or ""): optional, sent only when set. */
class VideoQualityTest extends TestCase
{
    public function testScheduleSendsVideoQualityOnlyWhenSet(): void
    {
        $meeting = new ScheduleMeeting('Sync', '123456', '10:00', 'AM', '24-12-2026', 'UTC');
        $this->assertArrayNotHasKey('video_quality', $meeting->prepare());
        $meeting->video_quality = '1080';
        $this->assertSame('1080', $meeting->prepare()['video_quality']);
    }

    public function testEditSendsVideoQualityOnlyWhenSet(): void
    {
        $edit = new EditMeeting('M1');
        $this->assertArrayNotHasKey('video_quality', $edit->prepare());
        // "" (the account's Config Settings) is a value, so it is sent.
        $edit->video_quality = '';
        $this->assertSame('', $edit->prepare()['video_quality']);
    }
}
