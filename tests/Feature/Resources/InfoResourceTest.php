<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Feature\Resources;

use DavitVardanyan\Netdata\DTOs\AgentInfo;
use DavitVardanyan\Netdata\Testing\NetdataFake;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class InfoResourceTest extends TestCase
{
    #[Test]
    public function it_gets_agent_info(): void
    {
        $fixture = $this->loadFixture('info.json');

        $fake = NetdataFake::create()
            ->fakeInfo($fixture);

        $client = $fake->toClient();
        $info = $client->info()->get();

        $this->assertInstanceOf(AgentInfo::class, $info);
        $this->assertSame('v2.9.0', $info->version);
        $this->assertSame('web-server-01', $info->hostname);

        $fake->assertCalled('/api/v3/info');
    }

    #[Test]
    public function it_gets_versions(): void
    {
        $fake = NetdataFake::create()
            ->fakeResponse('/api/v3/versions', [
                'agent' => 'v2.9.0',
            ]);

        $client = $fake->toClient();
        $result = $client->info()->versions();

        $this->assertIsArray($result);
        $fake->assertCalled('/api/v3/versions');
    }

    #[Test]
    public function it_gets_me(): void
    {
        $fake = NetdataFake::create()
            ->fakeResponse('/api/v3/me', [
                'authenticated' => false,
            ]);

        $client = $fake->toClient();
        $result = $client->info()->me();

        $this->assertIsArray($result);
        $fake->assertCalled('/api/v3/me');
    }

    #[Test]
    public function it_gets_settings(): void
    {
        $fake = NetdataFake::create()
            ->fakeResponse('/api/v3/settings', [
                'streaming' => true,
            ]);

        $client = $fake->toClient();
        $result = $client->info()->settings();

        $this->assertIsArray($result);
        $fake->assertCalled('/api/v3/settings');
    }

    /**
     * @return array<string, mixed>
     */
    private function loadFixture(string $filename): array
    {
        $content = file_get_contents(__DIR__ . '/../../Fixtures/' . $filename);
        assert($content !== false);

        /** @var array<string, mixed> */
        return json_decode($content, true, 512, JSON_THROW_ON_ERROR);
    }
}
