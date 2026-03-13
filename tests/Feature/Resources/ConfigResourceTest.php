<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Feature\Resources;

use DavitVardanyan\Netdata\Testing\NetdataFake;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ConfigResourceTest extends TestCase
{
    #[Test]
    public function it_gets_config_tree(): void
    {
        $fake = NetdataFake::create()
            ->fakeResponse('/api/v3/config', [
                'global' => ['memory_mode' => 'dbengine'],
            ]);

        $client = $fake->toClient();
        $result = $client->config()->tree();

        $this->assertIsArray($result);
        $fake->assertCalled('/api/v3/config');
    }

    #[Test]
    public function it_gets_variable(): void
    {
        $fake = NetdataFake::create()
            ->fakeResponse('/api/v3/variable', [
                'update_every' => 1,
            ]);

        $client = $fake->toClient();
        $result = $client->config()->variable();

        $this->assertIsArray($result);
        $fake->assertCalled('/api/v3/variable');
    }
}
