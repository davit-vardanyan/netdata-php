<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Unit\DTOs;

use DavitVardanyan\Netdata\DTOs\MetricData;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class MetricDataTest extends TestCase
{
    private function createSampleMetricData(): MetricData
    {
        // json2 format: each dimension value is [value, arp, pa]
        return MetricData::fromArray([
            'result' => [
                'labels' => ['time', 'user', 'system', 'idle'],
                'point' => ['arp' => 1, 'pa' => 2, 'value' => 0],
                'data' => [
                    [1709550000000, [12.5, 0, 0], [3.2, 0, 0], [84.3, 0, 0]],
                    [1709550060000, [15.8, 0, 0], [4.1, 0, 0], [80.1, 0, 0]],
                    [1709550120000, [10.2, 0, 0], [2.8, 0, 0], [87.0, 0, 0]],
                    [1709550180000, [25.1, 0, 0], [6.5, 0, 0], [68.4, 0, 0]],
                    [1709550240000, [18.3, 0, 0], [5.0, 0, 0], [76.7, 0, 0]],
                ],
                'points' => 5,
                'after' => 1709550000000,
                'before' => 1709550240000,
            ],
        ]);
    }

    #[Test]
    public function it_parses_json2_format(): void
    {
        $data = $this->createSampleMetricData();

        $this->assertSame(['user', 'system', 'idle'], $data->labels);
        $this->assertCount(5, $data->timestamps);
        $this->assertCount(5, $data->data);
        $this->assertSame(5, $data->points);
        $this->assertSame(1709550000000, $data->after);
        $this->assertSame(1709550240000, $data->before);
    }

    #[Test]
    public function it_extracts_values_from_dimension_arrays(): void
    {
        $data = $this->createSampleMetricData();

        $userValues = $data->dimension('user');
        $this->assertSame([12.5, 15.8, 10.2, 25.1, 18.3], $userValues);

        $systemValues = $data->dimension('system');
        $this->assertSame([3.2, 4.1, 2.8, 6.5, 5.0], $systemValues);
    }

    #[Test]
    public function it_returns_empty_for_unknown_dimension(): void
    {
        $data = $this->createSampleMetricData();

        $this->assertSame([], $data->dimension('nonexistent'));
    }

    #[Test]
    public function it_gets_latest_value(): void
    {
        $data = $this->createSampleMetricData();

        $this->assertSame(18.3, $data->latest('user'));
        $this->assertSame(5.0, $data->latest('system'));
    }

    #[Test]
    public function it_returns_null_for_latest_unknown_dimension(): void
    {
        $data = $this->createSampleMetricData();

        $this->assertNull($data->latest('nonexistent'));
    }

    #[Test]
    public function it_calculates_average(): void
    {
        $data = $this->createSampleMetricData();

        $avg = $data->average('user');
        // (12.5 + 15.8 + 10.2 + 25.1 + 18.3) / 5 = 16.38
        $this->assertEqualsWithDelta(16.38, $avg, 0.01);
    }

    #[Test]
    public function it_returns_zero_average_for_unknown_dimension(): void
    {
        $data = $this->createSampleMetricData();

        $this->assertSame(0.0, $data->average('nonexistent'));
    }

    #[Test]
    public function it_calculates_max(): void
    {
        $data = $this->createSampleMetricData();

        $this->assertSame(25.1, $data->max('user'));
        $this->assertSame(6.5, $data->max('system'));
    }

    #[Test]
    public function it_calculates_min(): void
    {
        $data = $this->createSampleMetricData();

        $this->assertSame(10.2, $data->min('user'));
        $this->assertSame(2.8, $data->min('system'));
    }

    #[Test]
    public function it_calculates_sum(): void
    {
        $data = $this->createSampleMetricData();

        $sum = $data->sum('user');
        $this->assertEqualsWithDelta(81.9, $sum, 0.01);
    }

    #[Test]
    public function it_converts_to_time_series(): void
    {
        $data = $this->createSampleMetricData();
        $series = $data->toTimeSeries();

        $this->assertCount(5, $series);
        $this->assertSame(1709550000000, $series[0]['timestamp']);
        $this->assertSame(12.5, $series[0]['user']);
        $this->assertSame(3.2, $series[0]['system']);
        $this->assertSame(84.3, $series[0]['idle']);
    }

    #[Test]
    public function it_checks_if_empty(): void
    {
        $data = $this->createSampleMetricData();
        $this->assertFalse($data->isEmpty());

        $empty = MetricData::fromArray(['result' => ['labels' => [], 'data' => []]]);
        $this->assertTrue($empty->isEmpty());
    }

    #[Test]
    public function it_serializes_to_json(): void
    {
        $data = $this->createSampleMetricData();
        $json = $data->jsonSerialize();

        $this->assertArrayHasKey('labels', $json);
        $this->assertArrayHasKey('timestamps', $json);
        $this->assertArrayHasKey('data', $json);
        $this->assertArrayHasKey('points', $json);
    }

    #[Test]
    public function it_handles_plain_numeric_values(): void
    {
        // Test fallback for plain numeric values (non-array dimensions)
        $data = MetricData::fromArray([
            'result' => [
                'labels' => ['time', 'value'],
                'data' => [
                    [1709550000000, 42.5],
                    [1709550060000, 38.2],
                ],
                'points' => 2,
                'after' => 1709550000000,
                'before' => 1709550060000,
            ],
        ]);

        $this->assertSame([42.5, 38.2], $data->dimension('value'));
    }

    #[Test]
    public function it_handles_missing_result_data(): void
    {
        $data = MetricData::fromArray([]);

        $this->assertSame([], $data->labels);
        $this->assertSame([], $data->timestamps);
        $this->assertSame([], $data->data);
        $this->assertTrue($data->isEmpty());
    }
}
