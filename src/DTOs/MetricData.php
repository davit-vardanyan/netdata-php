<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\DTOs;

use DavitVardanyan\Netdata\Support\Arr;

final readonly class MetricData implements \JsonSerializable
{
    /**
     * @param array<int, string> $labels
     * @param array<int, int> $timestamps
     * @param array<int, array<int, float|int|null>> $data
     * @param int $points
     * @param int $after
     * @param int $before
     */
    public function __construct(
        public array $labels,
        public array $timestamps,
        public array $data,
        public int $points,
        public int $after,
        public int $before,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return static
     */
    public static function fromArray(array $data): static
    {
        $body = $data;
        if (array_key_exists('body', $data) && is_array($data['body'])) {
            /** @var array<string, mixed> $body */
            $body = $data['body'];
        }

        /** @var array<string, mixed> $result */
        $result = $body;
        if (array_key_exists('result', $body) && is_array($body['result'])) {
            /** @var array<string, mixed> $result */
            $result = $body['result'];
        }

        $labels = self::parseLabels($result);

        /** @var array<int, array<int, float|int|null>> $rows */
        $rows = [];
        /** @var array<int, int> $timestamps */
        $timestamps = [];

        $rawData = Arr::getArray($result, 'data');
        foreach ($rawData as $row) {
            if (!is_array($row) || $row === []) {
                continue;
            }

            $firstValue = reset($row);
            $timestamps[] = is_int($firstValue) ? $firstValue : (int) (is_float($firstValue) || is_string($firstValue) ? $firstValue : 0);

            /** @var array<int, float|int|null> $values */
            $values = [];
            $dimensionArrays = array_slice($row, 1);
            foreach ($dimensionArrays as $dimValue) {
                // json2 format: each dimension is [value, arp, pa]
                if (is_array($dimValue) && $dimValue !== []) {
                    $val = reset($dimValue);
                    $values[] = self::toNumeric($val);
                } else {
                    // Fallback: plain numeric value
                    $values[] = self::toNumeric($dimValue);
                }
            }
            $rows[] = $values;
        }

        $pointsCount = count($rows);
        if (array_key_exists('points', $result) && is_int($result['points'])) {
            $pointsCount = $result['points'];
        }

        // v3 stores after/before in body.view, not in result
        /** @var array<string, mixed> $view */
        $view = Arr::getArray($body, 'view');

        $after = self::extractInt($result, 'after')
            ?? self::extractInt($view, 'after')
            ?? 0;

        $before = self::extractInt($result, 'before')
            ?? self::extractInt($view, 'before')
            ?? 0;

        return new static(
            labels: $labels !== [] ? array_slice($labels, 1) : $labels,
            timestamps: $timestamps,
            data: $rows,
            points: $pointsCount,
            after: $after,
            before: $before,
        );
    }

    /**
     * Get a single dimension's values as a flat array.
     *
     * @param string $name
     *
     * @return array<int, float|int|null>
     */
    public function dimension(string $name): array
    {
        $index = $this->getDimensionIndex($name);

        if ($index === null) {
            return [];
        }

        return array_map(
            static fn (array $row): float|int|null => $row[$index] ?? null,
            $this->data,
        );
    }

    /**
     * Get the latest value for a dimension.
     *
     * @param string $name
     *
     * @return float|int|null
     */
    public function latest(string $name): float|int|null
    {
        $values = $this->dimension($name);

        if ($values === []) {
            return null;
        }

        for ($i = count($values) - 1; $i >= 0; $i--) {
            if ($values[$i] !== null) {
                return $values[$i];
            }
        }

        return null;
    }

    /**
     * Get average for a dimension over the queried period.
     *
     * @param string $name
     *
     * @return float
     */
    public function average(string $name): float
    {
        $values = $this->getNumericValues($name);

        if ($values === []) {
            return 0.0;
        }

        return array_sum($values) / count($values);
    }

    /**
     * Get max for a dimension.
     *
     * @param string $name
     *
     * @return float
     */
    public function max(string $name): float
    {
        $values = $this->getNumericValues($name);

        if ($values === []) {
            return 0.0;
        }

        return (float) max($values);
    }

    /**
     * Get min for a dimension.
     *
     * @param string $name
     *
     * @return float
     */
    public function min(string $name): float
    {
        $values = $this->getNumericValues($name);

        if ($values === []) {
            return 0.0;
        }

        return (float) min($values);
    }

    /**
     * Get sum for a dimension.
     *
     * @param string $name
     *
     * @return float
     */
    public function sum(string $name): float
    {
        $values = $this->getNumericValues($name);

        return (float) array_sum($values);
    }

    /**
     * Convert to a format suitable for charting libraries.
     *
     * @return array<int, array<string, float|int|null|string>>
     */
    public function toTimeSeries(): array
    {
        $series = [];

        foreach ($this->data as $i => $row) {
            /** @var array<string, float|int|null|string> $point */
            $point = ['timestamp' => $this->timestamps[$i] ?? 0];

            foreach ($this->labels as $j => $label) {
                $point[$label] = $row[$j] ?? null;
            }

            $series[] = $point;
        }

        return $series;
    }

    /**
     * Check if the dataset is empty.
     *
     * @return bool
     */
    public function isEmpty(): bool
    {
        return $this->data === [];
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'labels' => $this->labels,
            'timestamps' => $this->timestamps,
            'data' => $this->data,
            'points' => $this->points,
            'after' => $this->after,
            'before' => $this->before,
        ];
    }

    /**
     * @param array<string, mixed> $data
     * @param string $key
     *
     * @return int|null
     */
    private static function extractInt(array $data, string $key): ?int
    {
        if (array_key_exists($key, $data) && is_int($data[$key])) {
            return $data[$key];
        }

        return null;
    }

    /**
     * @param array<string, mixed> $result
     *
     * @return array<int, string>
     */
    private static function parseLabels(array $result): array
    {
        $labels = [];
        $rawLabels = Arr::getArray($result, 'labels');
        foreach ($rawLabels as $label) {
            if (is_string($label)) {
                $labels[] = $label;
            } elseif (is_int($label) || is_float($label)) {
                $labels[] = (string) $label;
            }
        }

        return $labels;
    }

    /**
     * @param mixed $val
     *
     * @return float|int|null
     */
    private static function toNumeric(mixed $val): float|int|null
    {
        if ($val === null) {
            return null;
        }
        if (is_int($val)) {
            return $val;
        }
        if (is_float($val)) {
            return $val;
        }
        if (is_string($val) && is_numeric($val)) {
            return (float) $val;
        }

        return null;
    }

    /**
     * @param string $name
     *
     * @return int|null
     */
    private function getDimensionIndex(string $name): ?int
    {
        $index = array_search($name, $this->labels, true);

        return $index !== false ? (int) $index : null;
    }

    /**
     * @param string $name
     *
     * @return array<int, float>
     */
    private function getNumericValues(string $name): array
    {
        $values = $this->dimension($name);

        return array_values(array_map(
            static fn (float|int|null $v): float => (float) $v,
            array_filter(
                $values,
                static fn (float|int|null $v): bool => $v !== null,
            ),
        ));
    }
}
