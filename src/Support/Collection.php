<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Support;

/**
 * @template T
 *
 * @implements \IteratorAggregate<int, T>
 */
final class Collection implements \IteratorAggregate, \Countable, \JsonSerializable
{
    /**
     * @param array<int, T> $items
     */
    public function __construct(private readonly array $items = [])
    {
    }

    /**
     * @return int
     */
    public function count(): int
    {
        return count($this->items);
    }

    /**
     * @return bool
     */
    public function isEmpty(): bool
    {
        return $this->items === [];
    }

    /**
     * @return T|null
     */
    public function first(): mixed
    {
        if ($this->items === []) {
            return null;
        }

        return $this->items[array_key_first($this->items)];
    }

    /**
     * @return T|null
     */
    public function last(): mixed
    {
        if ($this->items === []) {
            return null;
        }

        return $this->items[array_key_last($this->items)];
    }

    /**
     * @template U
     *
     * @param callable(T): U $callback
     *
     * @return self<U>
     */
    public function map(callable $callback): self
    {
        return new self(array_map($callback, $this->items));
    }

    /**
     * @param callable(T): bool $callback
     *
     * @return self<T>
     */
    public function filter(callable $callback): self
    {
        return new self(array_values(array_filter($this->items, $callback)));
    }

    /**
     * @param callable(T): bool $callback
     *
     * @return T|null
     */
    public function find(callable $callback): mixed
    {
        foreach ($this->items as $item) {
            if ($callback($item)) {
                return $item;
            }
        }

        return null;
    }

    /**
     * @return array<int, T>
     */
    public function toArray(): array
    {
        return $this->items;
    }

    /**
     * @return \ArrayIterator<int, T>
     */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->items);
    }

    /**
     * @return array<int, T>
     */
    public function jsonSerialize(): array
    {
        return $this->items;
    }
}
