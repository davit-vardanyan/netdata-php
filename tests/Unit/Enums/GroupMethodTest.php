<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Unit\Enums;

use DavitVardanyan\Netdata\Enums\AlertStatus;
use DavitVardanyan\Netdata\Enums\Format;
use DavitVardanyan\Netdata\Enums\GroupMethod;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class GroupMethodTest extends TestCase
{
    #[Test]
    public function group_method_has_correct_values(): void
    {
        $this->assertSame('average', GroupMethod::Average->value);
        $this->assertSame('sum', GroupMethod::Sum->value);
        $this->assertSame('min', GroupMethod::Min->value);
        $this->assertSame('max', GroupMethod::Max->value);
        $this->assertSame('incremental_sum', GroupMethod::IncrementalSum->value);
        $this->assertSame('stddev', GroupMethod::StandardDeviation->value);
        $this->assertSame('median', GroupMethod::Median->value);
        $this->assertSame('ses', GroupMethod::SingleExponentialSmoothing->value);
        $this->assertSame('des', GroupMethod::DoubleExponentialSmoothing->value);
        $this->assertSame('countvalues', GroupMethod::CountValues->value);
    }

    #[Test]
    public function group_method_can_be_created_from_value(): void
    {
        $this->assertSame(GroupMethod::Average, GroupMethod::from('average'));
        $this->assertSame(GroupMethod::Sum, GroupMethod::from('sum'));
        $this->assertNull(GroupMethod::tryFrom('invalid'));
    }

    #[Test]
    public function format_has_correct_values(): void
    {
        $this->assertSame('json', Format::Json->value);
        $this->assertSame('json2', Format::Json2->value);
        $this->assertSame('csv', Format::Csv->value);
        $this->assertSame('tsv', Format::Tsv->value);
        $this->assertSame('html', Format::Html->value);
    }

    #[Test]
    public function alert_status_has_correct_values(): void
    {
        $this->assertSame('warning', AlertStatus::Warning->value);
        $this->assertSame('critical', AlertStatus::Critical->value);
        $this->assertSame('clear', AlertStatus::Clear->value);
    }
}
