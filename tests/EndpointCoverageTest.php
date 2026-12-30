<?php

namespace MeetHourApp\Tests;

use MeetHourApp\Client\Endpoints;
use MeetHourApp\Client\MeetHourClient;
use PHPUnit\Framework\TestCase;

/**
 * spec/endpoints.json is the list of public endpoints taken from the API's routes. Every one must have a method,
 * with the same path, verb and required fields.
 */
final class EndpointCoverageTest extends TestCase
{
    /** @return array<int, array<string, mixed>> */
    private function spec(): array
    {
        $spec = json_decode((string) file_get_contents(__DIR__ . '/../spec/endpoints.json'), true);
        $this->assertIsArray($spec);

        return $spec['endpoints'];
    }

    public function testEveryEndpointInTheSpecIsInTheEndpointTable(): void
    {
        $missing = [];
        foreach ($this->spec() as $endpoint) {
            $name = $endpoint['name'];
            if (!isset(Endpoints::ALL[$name])) {
                $missing[] = $name;
                continue;
            }
            $definition = Endpoints::ALL[$name];
            $this->assertSame($endpoint['path'], $definition['path'], $name);
            $this->assertSame($endpoint['http'], $definition['http'], $name);
            $this->assertSame($endpoint['module'], $definition['module'], $name);
            $this->assertSame($endpoint['required'], $definition['required'], $name);
            $this->assertSame($endpoint['auth'], $definition['auth'], $name);
        }
        $this->assertSame([], $missing, 'Endpoints in spec/endpoints.json with no SDK entry');
        $this->assertCount(count($this->spec()), Endpoints::ALL, 'Endpoint table has entries the spec does not');
    }

    public function testEveryEndpointHasAMethodOnItsGroup(): void
    {
        $client = new MeetHourClient();
        foreach (Endpoints::ALL as $name => $definition) {
            $group = $client->{$definition['module']};
            $this->assertTrue(method_exists($group, $name), sprintf('%s::%s() is missing', get_class($group), $name));
        }
    }
}
