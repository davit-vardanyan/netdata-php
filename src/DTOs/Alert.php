<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\DTOs;

use DavitVardanyan\Netdata\Enums\AlertStatus;
use DavitVardanyan\Netdata\Support\Arr;

final readonly class Alert implements \JsonSerializable
{
    /**
     * @param string $name
     * @param string $chart
     * @param AlertStatus $status
     * @param float|null $value
     * @param string $units
     * @param string $info
     * @param int $lastStatusChange
     */
    public function __construct(
        public string $name,
        public string $chart,
        public AlertStatus $status,
        public ?float $value,
        public string $units,
        public string $info,
        public int $lastStatusChange,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return static
     */
    public static function fromArray(array $data): static
    {
        // v3 summary format uses abbreviated keys: nm, sum, cr, wr, cl, ctx
        if (array_key_exists('nm', $data) && !array_key_exists('name', $data)) {
            return static::fromV3Summary($data);
        }

        $statusString = Arr::getString($data, 'status', 'clear');
        $status = AlertStatus::tryFrom($statusString) ?? AlertStatus::Clear;

        return new static(
            name: Arr::getString($data, 'name'),
            chart: Arr::getString($data, 'chart'),
            status: $status,
            value: Arr::getNullableFloat($data, 'value'),
            units: Arr::getString($data, 'units'),
            info: Arr::getString($data, 'info'),
            lastStatusChange: Arr::getInt($data, 'last_status_change'),
        );
    }

    /**
     * Parse from v3 alerts summary format.
     *
     * @param array<string, mixed> $data
     *
     * @return static
     */
    private static function fromV3Summary(array $data): static
    {
        $cr = Arr::getInt($data, 'cr');
        $wr = Arr::getInt($data, 'wr');

        $status = match (true) {
            $cr > 0 => AlertStatus::Critical,
            $wr > 0 => AlertStatus::Warning,
            default => AlertStatus::Clear,
        };

        $contexts = Arr::getArray($data, 'ctx');
        $chart = '';
        if ($contexts !== [] && is_string($contexts[0] ?? null)) {
            $chart = (string) $contexts[0];
        }

        return new static(
            name: Arr::getString($data, 'nm'),
            chart: $chart,
            status: $status,
            value: null,
            units: '',
            info: Arr::getString($data, 'sum'),
            lastStatusChange: 0,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'name' => $this->name,
            'chart' => $this->chart,
            'status' => $this->status->value,
            'value' => $this->value,
            'units' => $this->units,
            'info' => $this->info,
            'last_status_change' => $this->lastStatusChange,
        ];
    }
}
