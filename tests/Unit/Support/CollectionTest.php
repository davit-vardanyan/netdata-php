<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Unit\Support;

use DavitVardanyan\Netdata\Support\Collection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class CollectionTest extends TestCase
{
    #[Test]
    public function it_counts_items(): void
    {
        $collection = new Collection([1, 2, 3]);
        $this->assertSame(3, $collection->count());
        $this->assertCount(3, $collection);
    }

    #[Test]
    public function it_checks_if_empty(): void
    {
        $empty = new Collection();
        $nonEmpty = new Collection([1]);

        $this->assertTrue($empty->isEmpty());
        $this->assertFalse($nonEmpty->isEmpty());
    }

    #[Test]
    public function it_returns_first_item(): void
    {
        $collection = new Collection(['a', 'b', 'c']);
        $this->assertSame('a', $collection->first());
    }

    #[Test]
    public function it_returns_null_for_first_on_empty(): void
    {
        $collection = new Collection();
        $this->assertNull($collection->first());
    }

    #[Test]
    public function it_returns_last_item(): void
    {
        $collection = new Collection(['a', 'b', 'c']);
        $this->assertSame('c', $collection->last());
    }

    #[Test]
    public function it_returns_null_for_last_on_empty(): void
    {
        $collection = new Collection();
        $this->assertNull($collection->last());
    }

    #[Test]
    public function it_maps_items(): void
    {
        $collection = new Collection([1, 2, 3]);
        $mapped = $collection->map(fn (int $v): int => $v * 2);

        $this->assertSame([2, 4, 6], $mapped->toArray());
    }

    #[Test]
    public function it_filters_items(): void
    {
        $collection = new Collection([1, 2, 3, 4, 5]);
        $filtered = $collection->filter(fn (int $v): bool => $v > 3);

        $this->assertSame([4, 5], $filtered->toArray());
    }

    #[Test]
    public function it_finds_item(): void
    {
        $collection = new Collection(['apple', 'banana', 'cherry']);
        $found = $collection->find(fn (string $v): bool => str_starts_with($v, 'b'));

        $this->assertSame('banana', $found);
    }

    #[Test]
    public function it_returns_null_when_find_fails(): void
    {
        $collection = new Collection(['apple', 'banana']);
        $found = $collection->find(fn (string $v): bool => $v === 'cherry');

        $this->assertNull($found);
    }

    #[Test]
    public function it_converts_to_array(): void
    {
        $items = [1, 2, 3];
        $collection = new Collection($items);

        $this->assertSame($items, $collection->toArray());
    }

    #[Test]
    public function it_is_iterable(): void
    {
        $items = ['a', 'b', 'c'];
        $collection = new Collection($items);
        $result = [];

        foreach ($collection as $item) {
            $result[] = $item;
        }

        $this->assertSame($items, $result);
    }

    #[Test]
    public function it_serializes_to_json(): void
    {
        $collection = new Collection([1, 2, 3]);

        $this->assertSame('[1,2,3]', json_encode($collection));
    }
}
