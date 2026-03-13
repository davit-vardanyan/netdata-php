<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Feature\Resources;

use DavitVardanyan\Netdata\Testing\NetdataFake;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ClaimResourceTest extends TestCase
{
    #[Test]
    public function it_gets_claim_info(): void
    {
        $fake = NetdataFake::create()
            ->fakeResponse('/api/v3/claim', [
                'claimed' => false,
            ]);

        $client = $fake->toClient();
        $result = $client->claim()->info();

        $this->assertIsArray($result);
        $fake->assertCalled('/api/v3/claim');
    }
}
