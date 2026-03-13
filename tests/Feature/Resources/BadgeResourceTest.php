<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Feature\Resources;

use DavitVardanyan\Netdata\Testing\NetdataFake;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class BadgeResourceTest extends TestCase
{
    #[Test]
    public function it_gets_badge_svg(): void
    {
        $svgContent = '<svg>badge</svg>';

        $fake = NetdataFake::create()
            ->fakeRawResponse('/api/v3/badge.svg', $svgContent);

        $client = $fake->toClient();
        $result = $client->badges()->svg('system.cpu');

        $this->assertSame($svgContent, $result);
        $fake->assertCalled('/api/v3/badge.svg');
    }
}
