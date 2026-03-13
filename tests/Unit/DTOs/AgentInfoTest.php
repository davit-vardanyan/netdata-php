<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Unit\DTOs;

use DavitVardanyan\Netdata\DTOs\AgentInfo;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class AgentInfoTest extends TestCase
{
    #[Test]
    public function it_creates_from_array(): void
    {
        $info = AgentInfo::fromArray([
            'version' => 'v2.9.0',
            'uid' => 'agent-uid-123',
            'hostname' => 'web-server-01',
            'os' => 'linux',
            'architecture' => 'x86_64',
            'cpus' => 8,
            'host_labels' => [
                '_os_name' => 'Ubuntu',
                '_os_version' => '22.04',
            ],
        ]);

        $this->assertSame('v2.9.0', $info->version);
        $this->assertSame('agent-uid-123', $info->uid);
        $this->assertSame('web-server-01', $info->hostname);
        $this->assertSame('linux', $info->os);
        $this->assertSame('x86_64', $info->architecture);
        $this->assertSame(8, $info->cpus);
        $this->assertSame('Ubuntu', $info->hostLabels['_os_name']);
    }

    #[Test]
    public function it_handles_missing_host_labels(): void
    {
        $info = AgentInfo::fromArray([
            'version' => 'v2.9.0',
            'uid' => 'uid',
            'hostname' => 'host',
            'os' => 'linux',
            'architecture' => 'x86_64',
            'cpus' => 4,
        ]);

        $this->assertSame([], $info->hostLabels);
    }

    #[Test]
    public function it_serializes_to_json(): void
    {
        $info = new AgentInfo(
            version: 'v2.9.0',
            uid: 'uid',
            hostname: 'host',
            os: 'linux',
            architecture: 'x86_64',
            cpus: 4,
            hostLabels: ['key' => 'value'],
        );

        $json = $info->jsonSerialize();

        $this->assertSame('v2.9.0', $json['version']);
        $this->assertSame(['key' => 'value'], $json['host_labels']);
    }
}
