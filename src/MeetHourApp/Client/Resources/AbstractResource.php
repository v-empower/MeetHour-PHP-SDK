<?php

namespace MeetHourApp\Client\Resources;

use MeetHourApp\Client\MeetHourClient;

/**
 * Base class of the endpoint groups ($client->meetings, $client->contacts, ...).
 */
abstract class AbstractResource
{
    /** @var MeetHourClient */
    protected $client;

    public function __construct(MeetHourClient $client)
    {
        $this->client = $client;
    }
}
