<?php
namespace MeetHourApp\Types;

/**
 * Body for archiveMeeting: send the meeting's meeting_id, its numeric id, or both.
 */
class ArchiveMeeting {
    public ?string $meeting_id;
    /** @var int|string|null */
    public $id;
    public ?int $send_calendar_invite;
    /**
     * @param int|string|null $id
     */
    public function __construct(?string $meeting_id = null, $id = null, ?int $send_calendar_invite = null) {
        if (($meeting_id === null || $meeting_id === '') && ($id === null || $id === '')) {
            throw new \InvalidArgumentException('archiveMeeting needs id or meeting_id');
        }
        $this->meeting_id = $meeting_id;
        $this->id = $id;
        $this->send_calendar_invite = $send_calendar_invite;
    }
    public function prepare() {
        return array_filter([
            "id" => $this->id,
            "meeting_id" => $this->meeting_id,
            "send_calendar_invite" => $this->send_calendar_invite,
        ], function ($value) {
            return $value !== null && $value !== '';
        });
    }
}
