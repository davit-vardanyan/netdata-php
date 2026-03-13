<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\DTOs;

use DavitVardanyan\Netdata\Support\Arr;

final readonly class AgentInfo implements \JsonSerializable
{
    /**
     * @param string $version
     * @param string $uid
     * @param string $hostname
     * @param string $os
     * @param string $architecture
     * @param int $cpus
     * @param array<string, string> $hostLabels
     */
    public function __construct(
        public string $version,
        public string $uid,
        public string $hostname,
        public string $os,
        public string $architecture,
        public int $cpus,
        public array $hostLabels,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return static
     */
    public static function fromArray(array $data): static
    {
        $agents = Arr::getArray($data, 'agents');

        if ($agents !== [] && is_array($agents[0] ?? null)) {
            /** @var array<string, mixed> $firstAgent */
            $firstAgent = $agents[0];

            return static::fromV3Agent($firstAgent);
        }

        return static::fromFlatArray($data);
    }

    /**
     * Parse from a v3 /api/v3/info agent entry.
     *
     * @param array<string, mixed> $agent
     *
     * @return static
     */
    private static function fromV3Agent(array $agent): static
    {
        /** @var array<string, mixed> $app */
        $app = Arr::getArray($agent, 'application');

        /** @var array<string, mixed> $pkg */
        $pkg = Arr::getArray($app, 'package');

        /** @var array<string, mixed> $os */
        $os = Arr::getArray($app, 'os');

        /** @var array<string, mixed> $hw */
        $hw = Arr::getArray($app, 'hw');

        $rawLabels = Arr::getArray($agent, 'labels');
        /** @var array<string, string> $hostLabels */
        $hostLabels = [];
        foreach ($rawLabels as $k => $v) {
            if (is_string($k) && is_string($v)) {
                $hostLabels[$k] = $v;
            }
        }

        return new static(
            version: Arr::getString($pkg, 'version'),
            uid: Arr::getString($agent, 'nd'),
            hostname: Arr::getString($agent, 'nm'),
            os: Arr::getString($os, 'os'),
            architecture: Arr::getFirstString($hw, ['cpu_architecture'], Arr::getString($pkg, 'arch')),
            cpus: Arr::getInt($hw, 'cpu_cores'),
            hostLabels: $hostLabels,
        );
    }

    /**
     * Parse from the flat key format (v1/v2 or test data).
     *
     * @param array<string, mixed> $data
     *
     * @return static
     */
    private static function fromFlatArray(array $data): static
    {
        $rawLabels = Arr::getArray($data, 'host_labels');
        /** @var array<string, string> $hostLabels */
        $hostLabels = [];
        foreach ($rawLabels as $k => $v) {
            if (is_string($k) && is_string($v)) {
                $hostLabels[$k] = $v;
            }
        }

        return new static(
            version: Arr::getString($data, 'version'),
            uid: Arr::getString($data, 'uid'),
            hostname: Arr::getString($data, 'hostname'),
            os: Arr::getString($data, 'os'),
            architecture: Arr::getString($data, 'architecture'),
            cpus: Arr::getInt($data, 'cpus'),
            hostLabels: $hostLabels,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'version' => $this->version,
            'uid' => $this->uid,
            'hostname' => $this->hostname,
            'os' => $this->os,
            'architecture' => $this->architecture,
            'cpus' => $this->cpus,
            'host_labels' => $this->hostLabels,
        ];
    }
}
