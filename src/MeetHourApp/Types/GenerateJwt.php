<?php
namespace MeetHourApp\Types;
class GenerateJwt {
    public string $meeting_id;
    public ?int $contact_id;
    public ?object $ui_config;
    /**
     * Optional conference config. config['customResolution']: 720, 480, 360 or 240 lock the quality;
     * 1080 (Full HD) or 2160 (Ultra HD) set the starting quality and ceiling (participants can pick lower) and need
     * the meeting owner's plan, otherwise code 1151. Any other value answers code 1150.
     */
    public ?array $config;

    public function __construct(string $meeting_id){
        $this->meeting_id = $meeting_id;
        $this->contact_id = null;
        $this->ui_config = null;
        $this->config = null;
    }
    public function prepare() {
        $generateJwtProperties = [
            "meeting_id" => $this->meeting_id,
            "contact_id" => $this->contact_id,
            "config" => $this->config,
            "ui_config" => $this->ui_config,
        ];
        foreach ($generateJwtProperties as $key => $value) {
            if ($value === null) {
              unset($generateJwtProperties[$key]);
            }
          }
        return $generateJwtProperties;
    }
}