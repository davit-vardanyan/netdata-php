<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Unit\DTOs;

use DavitVardanyan\Netdata\DTOs\Node;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class NodeTest extends TestCase
{
    #[Test]
    public function it_creates_from_complete_data(): void
    {
        $node = Node::fromArray([
            'id' => 'node-001',
            'name' => 'web-server',
            'os' => 'linux',
            'osName' => 'Ubuntu',
            'osVersion' => '24.04 LTS',
            'kernelName' => 'Linux',
            'kernelVersion' => '6.17.0',
            'architecture' => 'aarch64',
            'cpus' => 8,
            'memory' => '16 GiB',
            'diskSpace' => '80 GiB',
            'version' => 'v2.9.0',
            'machineGUID' => 'guid-001',
            'services' => ['Web Log', 'MySQL'],
        ]);

        $this->assertSame('node-001', $node->id);
        $this->assertSame('web-server', $node->name);
        $this->assertSame('linux', $node->os);
        $this->assertSame('Ubuntu', $node->osName);
        $this->assertSame('24.04 LTS', $node->osVersion);
        $this->assertSame('Linux', $node->kernelName);
        $this->assertSame('aarch64', $node->architecture);
        $this->assertSame(8, $node->cpus);
        $this->assertSame('16 GiB', $node->memory);
        $this->assertSame('guid-001', $node->machineGuid);
        $this->assertSame(['Web Log', 'MySQL'], $node->services);
    }

    #[Test]
    public function it_creates_from_partial_data(): void
    {
        $node = Node::fromArray([
            'id' => 'node-002',
            'name' => 'db-server',
            'os' => 'linux',
        ]);

        $this->assertSame('node-002', $node->id);
        $this->assertSame('db-server', $node->name);
        $this->assertNull($node->osName);
        $this->assertNull($node->cpus);
        $this->assertSame([], $node->services);
    }

    #[Test]
    public function it_handles_empty_data(): void
    {
        $node = Node::fromArray([]);

        $this->assertSame('', $node->id);
        $this->assertSame('', $node->name);
        $this->assertSame('', $node->os);
    }

    #[Test]
    public function it_handles_extra_keys(): void
    {
        $node = Node::fromArray([
            'id' => 'node-001',
            'name' => 'test',
            'os' => 'linux',
            'unknown' => 'value',
        ]);

        $this->assertSame('node-001', $node->id);
    }

    #[Test]
    public function it_serializes_to_json(): void
    {
        $node = Node::fromArray([
            'id' => 'node-001',
            'name' => 'web-server',
            'os' => 'linux',
            'osName' => 'Ubuntu',
            'cpus' => 4,
            'services' => ['Web Log'],
            'machineGUID' => 'guid-001',
        ]);

        $json = $node->jsonSerialize();

        $this->assertSame('node-001', $json['id']);
        $this->assertSame('web-server', $json['name']);
        $this->assertSame('Ubuntu', $json['osName']);
        $this->assertSame(4, $json['cpus']);
        $this->assertSame(['Web Log'], $json['services']);
        $this->assertSame('guid-001', $json['machineGUID']);
    }
}
