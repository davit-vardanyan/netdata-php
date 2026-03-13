<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Unit\DTOs;

use DavitVardanyan\Netdata\DTOs\Context;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ContextTest extends TestCase
{
    #[Test]
    public function it_creates_from_array(): void
    {
        $context = Context::fromArray([
            'id' => 'system.cpu',
            'name' => 'system.cpu',
            'family' => 'cpu',
            'chart_type' => 'stacked',
            'units' => 'percentage',
            'priority' => 100,
            'first_entry' => 1709540000,
            'last_entry' => 1709550000,
        ]);

        $this->assertSame('system.cpu', $context->id);
        $this->assertSame('system.cpu', $context->name);
        $this->assertSame('cpu', $context->family);
        $this->assertSame('stacked', $context->chartType);
        $this->assertSame('percentage', $context->units);
        $this->assertSame(100, $context->priority);
        $this->assertSame(1709540000, $context->firstEntry);
        $this->assertSame(1709550000, $context->lastEntry);
    }

    #[Test]
    public function it_serializes_to_json(): void
    {
        $context = new Context(
            id: 'system.ram',
            name: 'system.ram',
            family: 'ram',
            chartType: 'stacked',
            units: 'MiB',
            priority: 200,
            firstEntry: 1709540000,
            lastEntry: 1709550000,
        );

        $json = $context->jsonSerialize();

        $this->assertSame('system.ram', $json['id']);
        $this->assertSame('stacked', $json['chart_type']);
        $this->assertSame(200, $json['priority']);
    }
}
