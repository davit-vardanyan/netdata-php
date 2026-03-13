<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\DTOs;

use DavitVardanyan\Netdata\Support\Arr;

final readonly class Node implements \JsonSerializable
{
    /**
     * @param string $id
     * @param string $name
     * @param string $os
     * @param string|null $osName
     * @param string|null $osVersion
     * @param string|null $kernelName
     * @param string|null $kernelVersion
     * @param string|null $architecture
     * @param int|null $cpus
     * @param string|null $memory
     * @param string|null $diskSpace
     * @param string|null $version
     * @param string|null $machineGuid
     * @param array<int, string> $services
     */
    public function __construct(
        public string $id,
        public string $name,
        public string $os,
        public ?string $osName,
        public ?string $osVersion,
        public ?string $kernelName,
        public ?string $kernelVersion,
        public ?string $architecture,
        public ?int $cpus,
        public ?string $memory,
        public ?string $diskSpace,
        public ?string $version,
        public ?string $machineGuid,
        public array $services,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return static
     */
    public static function fromArray(array $data): static
    {
        // Flatten v3 nested objects so their values are accessible as top-level keys.
        /** @var array<string, mixed> $osData */
        $osData = Arr::getArray($data, 'os');
        /** @var array<string, mixed> $hwData */
        $hwData = Arr::getArray($data, 'hw');
        /** @var array<string, mixed> $kernelData */
        $kernelData = Arr::getArray($osData, 'kernel');

        // Build a flat lookup that merges v3 nested values with top-level keys.
        // Top-level keys take precedence only when they are NOT the nested object
        // itself (e.g. the test format has 'os' => 'linux', while v3 has 'os' => [...]).
        $flat = $data;

        // v3: os.id -> flat 'os_id', os.nm -> flat 'os_nm', os.v -> flat 'os_v'
        if ($osData !== []) {
            $flat['os_id'] = Arr::getNullableString($osData, 'id');
            $flat['os_nm'] = Arr::getNullableString($osData, 'nm');
            $flat['os_v'] = Arr::getNullableString($osData, 'v');
        }

        // v3: os.kernel.nm -> flat 'kernel_nm', os.kernel.v -> flat 'kernel_v'
        if ($kernelData !== []) {
            $flat['kernel_nm'] = Arr::getNullableString($kernelData, 'nm');
            $flat['kernel_v'] = Arr::getNullableString($kernelData, 'v');
        }

        // v3: hw.architecture, hw.cpus, hw.memory, hw.disk_space
        if ($hwData !== []) {
            $flat['hw_architecture'] = Arr::getNullableString($hwData, 'architecture');
            $flat['hw_cpus'] = Arr::getNullableString($hwData, 'cpus');
            $flat['hw_memory'] = Arr::getNullableString($hwData, 'memory');
            $flat['hw_disk_space'] = Arr::getNullableString($hwData, 'disk_space');
        }

        // For 'os', the test format uses a plain string while v3 uses a nested object.
        // When the top-level 'os' key is an array (v3), fall back to os.id.
        $osValue = array_key_exists('os', $data) && is_string($data['os'])
            ? $data['os']
            : ($flat['os_id'] ?? '');

        return new static(
            id: Arr::getFirstString($flat, ['nd', 'id']),
            name: Arr::getFirstString($flat, ['nm', 'name']),
            os: is_string($osValue) ? $osValue : '',
            osName: Arr::getFirstNullableString($flat, ['os_nm', 'osName']),
            osVersion: Arr::getFirstNullableString($flat, ['os_v', 'osVersion']),
            kernelName: Arr::getFirstNullableString($flat, ['kernel_nm', 'kernelName']),
            kernelVersion: Arr::getFirstNullableString($flat, ['kernel_v', 'kernelVersion']),
            architecture: Arr::getFirstNullableString($flat, ['hw_architecture', 'architecture']),
            cpus: self::parseNullableIntFromKeys($flat, ['hw_cpus', 'cpus']),
            memory: Arr::getFirstNullableString($flat, ['hw_memory', 'memory']),
            diskSpace: Arr::getFirstNullableString($flat, ['hw_disk_space', 'diskSpace']),
            version: Arr::getFirstNullableString($flat, ['v', 'version']),
            machineGuid: Arr::getFirstNullableString($flat, ['mg', 'machineGUID']),
            services: self::parseStringArray(Arr::getArray($data, 'services')),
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
            'os' => $this->os,
            'osName' => $this->osName,
            'osVersion' => $this->osVersion,
            'kernelName' => $this->kernelName,
            'kernelVersion' => $this->kernelVersion,
            'architecture' => $this->architecture,
            'cpus' => $this->cpus,
            'memory' => $this->memory,
            'diskSpace' => $this->diskSpace,
            'version' => $this->version,
            'machineGUID' => $this->machineGuid,
            'services' => $this->services,
        ];
    }

    /**
     * @param array<string, mixed> $data
     * @param string $key
     *
     * @return int|null
     */
    private static function parseNullableInt(array $data, string $key): ?int
    {
        if (!array_key_exists($key, $data) || $data[$key] === null) {
            return null;
        }

        $val = $data[$key];

        if (is_int($val)) {
            return $val;
        }

        if (is_string($val) && is_numeric($val)) {
            return (int) $val;
        }

        return null;
    }

    /**
     * Try multiple keys and return the first parseable int value.
     *
     * @param array<string, mixed> $data
     * @param array<int, string> $keys
     *
     * @return int|null
     */
    private static function parseNullableIntFromKeys(array $data, array $keys): ?int
    {
        foreach ($keys as $key) {
            $result = self::parseNullableInt($data, $key);
            if ($result !== null) {
                return $result;
            }
        }

        return null;
    }

    /**
     * @param array<int|string, mixed> $items
     *
     * @return array<int, string>
     */
    private static function parseStringArray(array $items): array
    {
        $result = [];
        foreach ($items as $item) {
            if (is_string($item)) {
                $result[] = $item;
            }
        }

        return $result;
    }
}
