<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\DTOs;

use DavitVardanyan\Netdata\Support\Arr;

final readonly class Context implements \JsonSerializable
{
    /**
     * @param string $id
     * @param string $name
     * @param string $family
     * @param string $chartType
     * @param string $units
     * @param int $priority
     * @param int $firstEntry
     * @param int $lastEntry
     */
    public function __construct(
        public string $id,
        public string $name,
        public string $family,
        public string $chartType,
        public string $units,
        public int $priority,
        public int $firstEntry,
        public int $lastEntry,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return static
     */
    public static function fromArray(array $data): static
    {
        $id = Arr::getString($data, 'id');

        return new static(
            id: $id,
            name: Arr::getString($data, 'name', $id),
            family: Arr::getString($data, 'family'),
            chartType: Arr::getString($data, 'chart_type'),
            units: Arr::getString($data, 'units'),
            priority: Arr::getInt($data, 'priority'),
            firstEntry: Arr::getInt($data, 'first_entry'),
            lastEntry: Arr::getInt($data, 'last_entry'),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'family' => $this->family,
            'chart_type' => $this->chartType,
            'units' => $this->units,
            'priority' => $this->priority,
            'first_entry' => $this->firstEntry,
            'last_entry' => $this->lastEntry,
        ];
    }
}
