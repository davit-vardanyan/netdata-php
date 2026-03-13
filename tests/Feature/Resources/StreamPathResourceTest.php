<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Feature\Resources;

use DavitVardanyan\Netdata\Testing\NetdataFake;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class StreamPathResourceTest extends TestCase
{
    #[Test]
    public function it_gets_stream_path(): void
    {
        $fake = NetdataFake::create()
            ->fakeResponse('/api/v3/stream_path', [
                'paths' => [['source' => 'node-1', 'target' => 'parent']],
            ]);

        $client = $fake->toClient();
        $result = $client->streamPath()->get();

        $this->assertIsArray($result);
        $fake->assertCalled('/api/v3/stream_path');
    }
}
