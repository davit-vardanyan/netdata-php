<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Unit\Requests;

use DavitVardanyan\Netdata\Enums\Format;
use DavitVardanyan\Netdata\Enums\GroupMethod;
use DavitVardanyan\Netdata\Exceptions\ValidationException;
use DavitVardanyan\Netdata\Requests\DataQueryRequest;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class DataQueryRequestTest extends TestCase
{
    #[Test]
    public function it_builds_basic_query(): void
    {
        $request = DataQueryRequest::make()
            ->contexts('system.cpu');

        $query = $request->toQuery();

        $this->assertSame('system.cpu', $query['scope_contexts']);
        $this->assertSame('json2', $query['format']);
        $this->assertSame('average', $query['time_group']);
        $this->assertSame('-600', $query['after']);
        $this->assertSame('0', $query['before']);
        $this->assertSame('60', $query['points']);
    }

    #[Test]
    public function it_builds_complete_query(): void
    {
        $request = DataQueryRequest::make()
            ->contexts('system.cpu')
            ->after(-3600)
            ->before(0)
            ->points(60)
            ->group(GroupMethod::Average)
            ->dimensions(['user', 'system'])
            ->nodes('node-001');

        $query = $request->toQuery();

        $this->assertSame('system.cpu', $query['scope_contexts']);
        $this->assertSame('node-001', $query['scope_nodes']);
        $this->assertSame('user|system', $query['filter_dimensions']);
        $this->assertSame('-3600', $query['after']);
        $this->assertSame('0', $query['before']);
        $this->assertSame('60', $query['points']);
        $this->assertSame('average', $query['time_group']);
    }

    #[Test]
    public function it_is_immutable(): void
    {
        $request1 = DataQueryRequest::make()->contexts('system.cpu');
        $request2 = $request1->after(-3600);

        $query1 = $request1->toQuery();
        $query2 = $request2->toQuery();

        $this->assertSame('-600', $query1['after']); // default
        $this->assertSame('-3600', $query2['after']);
    }

    #[Test]
    public function it_throws_without_contexts(): void
    {
        $request = DataQueryRequest::make();

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('The "contexts" parameter is required');

        $request->toQuery();
    }

    #[Test]
    public function it_accepts_array_contexts(): void
    {
        $request = DataQueryRequest::make()
            ->contexts(['system.cpu', 'system.ram']);

        $query = $request->toQuery();

        $this->assertSame('system.cpu|system.ram', $query['scope_contexts']);
    }

    #[Test]
    public function it_accepts_array_nodes(): void
    {
        $request = DataQueryRequest::make()
            ->contexts('system.cpu')
            ->nodes(['node-1', 'node-2']);

        $query = $request->toQuery();

        $this->assertSame('node-1|node-2', $query['scope_nodes']);
    }

    #[Test]
    public function it_sets_aggregation_method(): void
    {
        $request = DataQueryRequest::make()
            ->contexts('system.cpu')
            ->aggregation('sum');

        $query = $request->toQuery();

        $this->assertSame('sum', $query['aggregation']);
    }

    #[Test]
    public function it_sets_group_by(): void
    {
        $request = DataQueryRequest::make()
            ->contexts('system.cpu')
            ->groupBy('node');

        $query = $request->toQuery();

        $this->assertSame('node', $query['group_by']);
    }

    #[Test]
    public function it_pipe_separates_labels(): void
    {
        $request = DataQueryRequest::make()
            ->contexts('system.cpu')
            ->labels(['label1:val1', 'label2:val2']);

        $query = $request->toQuery();

        $this->assertSame('label1:val1|label2:val2', $query['filter_labels']);
    }

    #[Test]
    public function it_sets_format(): void
    {
        $request = DataQueryRequest::make()
            ->contexts('system.cpu')
            ->format(Format::Csv);

        $query = $request->toQuery();

        $this->assertSame('csv', $query['format']);
    }

    #[Test]
    public function it_sets_options(): void
    {
        $request = DataQueryRequest::make()
            ->contexts('system.cpu')
            ->options(['jsonwrap', 'flip']);

        $query = $request->toQuery();

        $this->assertSame('jsonwrap|flip', $query['options']);
    }

    #[Test]
    public function it_sets_tier(): void
    {
        $request = DataQueryRequest::make()
            ->contexts('system.cpu')
            ->tier(1);

        $query = $request->toQuery();

        $this->assertSame('1', $query['tier']);
    }

    #[Test]
    public function it_sets_timeout(): void
    {
        $request = DataQueryRequest::make()
            ->contexts('system.cpu')
            ->timeoutMs(5000);

        $query = $request->toQuery();

        $this->assertSame('5000', $query['timeout']);
    }

    #[Test]
    public function it_omits_empty_optional_params(): void
    {
        $request = DataQueryRequest::make()
            ->contexts('system.cpu');

        $query = $request->toQuery();

        $this->assertArrayNotHasKey('scope_nodes', $query);
        $this->assertArrayNotHasKey('filter_dimensions', $query);
        $this->assertArrayNotHasKey('filter_labels', $query);
        $this->assertArrayNotHasKey('tier', $query);
        $this->assertArrayNotHasKey('timeout', $query);
    }
}
