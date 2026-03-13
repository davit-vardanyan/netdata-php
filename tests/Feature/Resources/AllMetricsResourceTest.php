<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Feature\Resources;

use DavitVardanyan\Netdata\Enums\AllMetricsFormat;
use DavitVardanyan\Netdata\Testing\NetdataFake;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class AllMetricsResourceTest extends TestCase
{
    #[Test]
    public function it_gets_all_metrics(): void
    {
        $prometheusOutput = "# HELP system_cpu CPU usage\nsystem_cpu{dim=\"user\"} 12.5\n";

        $fake = NetdataFake::create()
            ->fakeRawResponse('/api/v3/allmetrics', $prometheusOutput);

        $client = $fake->toClient();
        $result = $client->allMetrics()->get(AllMetricsFormat::Prometheus);

        $this->assertSame($prometheusOutput, $result);
        $fake->assertCalled('/api/v3/allmetrics');
    }
}
