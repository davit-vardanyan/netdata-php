<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Unit\Requests;

use DavitVardanyan\Netdata\Enums\WeightsMethod;
use DavitVardanyan\Netdata\Requests\WeightsRequest;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class WeightsRequestTest extends TestCase
{
    #[Test]
    public function it_builds_basic_query(): void
    {
        $request = WeightsRequest::make();

        $query = $request->toQuery();

        $this->assertSame('ks2', $query['method']);
        $this->assertSame('-600', $query['after']);
        $this->assertSame('0', $query['before']);
    }

    #[Test]
    public function it_builds_complete_query(): void
    {
        $request = WeightsRequest::make()
            ->contexts(['system.cpu', 'system.ram'])
            ->nodes('node-1')
            ->after(-3600)
            ->before(0)
            ->method(WeightsMethod::Volume)
            ->baseline(-7200, -3600);

        $query = $request->toQuery();

        $this->assertSame('system.cpu|system.ram', $query['scope_contexts']);
        $this->assertSame('node-1', $query['scope_nodes']);
        $this->assertSame('-3600', $query['after']);
        $this->assertSame('0', $query['before']);
        $this->assertSame('volume', $query['method']);
        $this->assertSame('-7200', $query['baseline_after']);
        $this->assertSame('-3600', $query['baseline_before']);
    }

    #[Test]
    public function it_is_immutable(): void
    {
        $request1 = WeightsRequest::make();
        $request2 = $request1->method(WeightsMethod::AnomalyRate);

        $query1 = $request1->toQuery();
        $query2 = $request2->toQuery();

        $this->assertSame('ks2', $query1['method']);
        $this->assertSame('anomaly-rate', $query2['method']);
    }

    #[Test]
    public function it_omits_empty_optional_params(): void
    {
        $request = WeightsRequest::make();

        $query = $request->toQuery();

        $this->assertArrayNotHasKey('scope_contexts', $query);
        $this->assertArrayNotHasKey('scope_nodes', $query);
        $this->assertArrayNotHasKey('baseline_after', $query);
        $this->assertArrayNotHasKey('baseline_before', $query);
    }
}
