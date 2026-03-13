<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Support;

/**
 * Type-safe array access helpers for PHPStan level 9 compliance.
 */
final class Arr
{
    /**
     * @param array<string, mixed> $data
     * @param string $key
     * @param string $default
     *
     * @return string
     */
    public static function getString(array $data, string $key, string $default = ''): string
    {
        if (!array_key_exists($key, $data)) {
            return $default;
        }

        $value = $data[$key];

        if (is_string($value)) {
            return $value;
        }

        if (is_int($value) || is_float($value) || is_bool($value)) {
            return (string) $value;
        }

        return $default;
    }

    /**
     * @param array<string, mixed> $data
     * @param string $key
     * @param int $default
     *
     * @return int
     */
    public static function getInt(array $data, string $key, int $default = 0): int
    {
        if (!array_key_exists($key, $data)) {
            return $default;
        }

        $value = $data[$key];

        if (is_int($value)) {
            return $value;
        }

        if (is_string($value) || is_float($value) || is_bool($value)) {
            return (int) $value;
        }

        return $default;
    }

    /**
     * @param array<string, mixed> $data
     * @param string $key
     * @param float $default
     *
     * @return float
     */
    public static function getFloat(array $data, string $key, float $default = 0.0): float
    {
        if (!array_key_exists($key, $data)) {
            return $default;
        }

        $value = $data[$key];

        if (is_float($value) || is_int($value)) {
            return (float) $value;
        }

        if (is_string($value) || is_bool($value)) {
            return (float) $value;
        }

        return $default;
    }

    /**
     * @param array<string, mixed> $data
     * @param string $key
     * @param bool $default
     *
     * @return bool
     */
    public static function getBool(array $data, string $key, bool $default = false): bool
    {
        if (!array_key_exists($key, $data)) {
            return $default;
        }

        $value = $data[$key];

        if (is_bool($value)) {
            return $value;
        }

        if (is_int($value) || is_string($value) || is_float($value)) {
            return (bool) $value;
        }

        return $default;
    }

    /**
     * @param array<string, mixed> $data
     * @param string $key
     *
     * @return string|null
     */
    public static function getNullableString(array $data, string $key): ?string
    {
        if (!array_key_exists($key, $data) || $data[$key] === null) {
            return null;
        }

        $value = $data[$key];

        if (is_string($value)) {
            return $value;
        }

        if (is_int($value) || is_float($value) || is_bool($value)) {
            return (string) $value;
        }

        return null;
    }

    /**
     * @param array<string, mixed> $data
     * @param string $key
     *
     * @return float|null
     */
    public static function getNullableFloat(array $data, string $key): ?float
    {
        if (!array_key_exists($key, $data) || $data[$key] === null) {
            return null;
        }

        $value = $data[$key];

        if (is_float($value) || is_int($value)) {
            return (float) $value;
        }

        if (is_string($value)) {
            return (float) $value;
        }

        return null;
    }

    /**
     * @param array<string, mixed> $data
     * @param string $key
     *
     * @return array<int|string, mixed>
     */
    public static function getArray(array $data, string $key): array
    {
        if (!array_key_exists($key, $data) || !is_array($data[$key])) {
            return [];
        }

        return $data[$key];
    }

    /**
     * @param array<string, mixed> $data
     * @param string $key
     *
     * @return mixed
     */
    public static function get(array $data, string $key): mixed
    {
        return $data[$key] ?? null;
    }

    /**
     * Try multiple keys and return the first string value found.
     *
     * @param array<string, mixed> $data
     * @param array<int, string> $keys
     * @param string $default
     *
     * @return string
     */
    public static function getFirstString(array $data, array $keys, string $default = ''): string
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $data) && $data[$key] !== null) {
                $value = $data[$key];

                if (is_string($value)) {
                    return $value;
                }

                if (is_int($value) || is_float($value) || is_bool($value)) {
                    return (string) $value;
                }
            }
        }

        return $default;
    }

    /**
     * Try multiple keys and return the first nullable string found.
     *
     * @param array<string, mixed> $data
     * @param array<int, string> $keys
     *
     * @return string|null
     */
    public static function getFirstNullableString(array $data, array $keys): ?string
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $data) && $data[$key] !== null) {
                $value = $data[$key];

                if (is_string($value)) {
                    return $value;
                }

                if (is_int($value) || is_float($value) || is_bool($value)) {
                    return (string) $value;
                }
            }
        }

        return null;
    }

    /**
     * Try multiple keys and return the first nullable float found.
     *
     * @param array<string, mixed> $data
     * @param array<int, string> $keys
     *
     * @return float|null
     */
    public static function getFirstNullableFloat(array $data, array $keys): ?float
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $data) && $data[$key] !== null) {
                $value = $data[$key];

                if (is_float($value) || is_int($value)) {
                    return (float) $value;
                }

                if (is_string($value)) {
                    return (float) $value;
                }
            }
        }

        return null;
    }

    /**
     * Parse a date from mixed value.
     *
     * @param mixed $value
     *
     * @return \DateTimeImmutable|null
     */
    public static function parseDate(mixed $value): ?\DateTimeImmutable
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof \DateTimeImmutable) {
            return $value;
        }

        try {
            if (is_int($value) || is_float($value)) {
                return new \DateTimeImmutable('@' . (int) $value);
            }

            if (is_string($value)) {
                if (is_numeric($value)) {
                    return new \DateTimeImmutable('@' . (int) $value);
                }

                return new \DateTimeImmutable($value);
            }

            return null;
        } catch (\Exception) {
            return null;
        }
    }
}
