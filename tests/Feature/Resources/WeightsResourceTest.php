<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Feature\Resources;

use DavitVardanyan\Netdata\Requests\WeightsRequest;
use DavitVardanyan\Netdata\Testing\NetdataFake;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class WeightsResourceTest extends TestCase
{
    #[Test]
    public function it_queries_weights(): void
    {
        $fake = NetdataFake::create()
            ->fakeWeights([
                'contexts' => ['system.cpu' => ['weight' => 0.95]],
            ]);

        $client = $fake->toClient();
        $request = WeightsRequest::make()->contexts('system.cpu');
        $result = $client->weights()->query($request);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('contexts', $result);

        $fake->assertCalled('/api/v3/weights');
    }
}
