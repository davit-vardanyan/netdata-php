<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Feature\Resources;

use DavitVardanyan\Netdata\Testing\NetdataFake;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class FunctionResourceTest extends TestCase
{
    #[Test]
    public function it_lists_functions(): void
    {
        $fake = NetdataFake::create()
            ->fakeFunctions([
                'functions' => ['processes', 'ebpf', 'network-connections'],
            ]);

        $client = $fake->toClient();
        $result = $client->functions()->list();

        $this->assertIsArray($result);
        $fake->assertCalled('/api/v3/functions');
    }

    #[Test]
    public function it_executes_function(): void
    {
        $fake = NetdataFake::create()
            ->fakeResponse('/api/v3/function', [
                'result' => ['data' => 'test'],
            ]);

        $client = $fake->toClient();
        $result = $client->functions()->execute('processes');

        $this->assertIsArray($result);
        $fake->assertCalled('/api/v3/function');
    }
}
