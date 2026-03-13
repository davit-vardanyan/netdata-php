<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Feature\Resources;

use DavitVardanyan\Netdata\Testing\NetdataFake;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class SearchResourceTest extends TestCase
{
    #[Test]
    public function it_searches(): void
    {
        $fake = NetdataFake::create()
            ->fakeSearch([
                'results' => [['name' => 'system.cpu']],
            ]);

        $client = $fake->toClient();
        $result = $client->search()->query('cpu');

        $this->assertIsArray($result);
        $fake->assertCalled('/api/v3/q');
    }
}
