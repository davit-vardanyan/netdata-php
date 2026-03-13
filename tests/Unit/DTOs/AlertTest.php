<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Unit\DTOs;

use DavitVardanyan\Netdata\DTOs\Alert;
use DavitVardanyan\Netdata\Enums\AlertStatus;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class AlertTest extends TestCase
{
    #[Test]
    public function it_creates_from_array(): void
    {
        $alert = Alert::fromArray([
            'name' => 'cpu_high',
            'chart' => 'system.cpu',
            'status' => 'warning',
            'value' => 85.5,
            'units' => '%',
            'info' => 'CPU usage high',
            'last_status_change' => 1709550000,
        ]);

        $this->assertSame('cpu_high', $alert->name);
        $this->assertSame('system.cpu', $alert->chart);
        $this->assertSame(AlertStatus::Warning, $alert->status);
        $this->assertSame(85.5, $alert->value);
        $this->assertSame('%', $alert->units);
        $this->assertSame('CPU usage high', $alert->info);
        $this->assertSame(1709550000, $alert->lastStatusChange);
    }

    #[Test]
    public function it_handles_unknown_status(): void
    {
        $alert = Alert::fromArray([
            'name' => 'test',
            'chart' => 'test.chart',
            'status' => 'unknown_status',
            'value' => null,
            'units' => '',
            'info' => '',
            'last_status_change' => 0,
        ]);

        $this->assertSame(AlertStatus::Clear, $alert->status);
    }

    #[Test]
    public function it_serializes_to_json(): void
    {
        $alert = new Alert(
            name: 'test',
            chart: 'system.cpu',
            status: AlertStatus::Critical,
            value: 95.0,
            units: '%',
            info: 'Critical',
            lastStatusChange: 1709550000,
        );

        $json = $alert->jsonSerialize();

        $this->assertSame('test', $json['name']);
        $this->assertSame('critical', $json['status']);
        $this->assertSame(95.0, $json['value']);
    }
}
