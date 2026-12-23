<?php

namespace MeetHourApp\Exceptions;

/**
 * A required field was missing, so the request was not sent.
 */
class MeetHourValidationException extends MeetHourException
{
    /** @var string[] */
    private $missingFields;

    /**
     * @param string[] $missingFields
     */
    public function __construct(string $endpoint, array $missingFields)
    {
        $this->missingFields = $missingFields;
        parent::__construct(sprintf('%s: missing required field(s): %s', $endpoint, implode(', ', $missingFields)));
    }

    /** @return string[] */
    public function getMissingFields(): array
    {
        return $this->missingFields;
    }
}
