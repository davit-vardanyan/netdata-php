<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Resources;

use DavitVardanyan\Netdata\Exceptions\NetdataException;
use DavitVardanyan\Netdata\NetdataConnector;

final class ConfigResource
{
    /**
     * @param NetdataConnector $connector
     */
    public function __construct(
        private readonly NetdataConnector $connector,
    ) {
    }

    /**
     * Get the full config tree.
     *
     * @return array<int|string, mixed>
     *
     * @throws NetdataException
     */
    public function tree(): array
    {
        $response = $this->connector->get('/api/v3/config');

        return $this->connector->parser()->parseBody($response);
    }

    /**
     * Get a specific config by ID.
     *
     * @param string $id
     *
     * @return array<int|string, mixed>
     *
     * @throws NetdataException
     */
    public function get(string $id): array
    {
        $response = $this->connector->get('/api/v3/config', ['id' => $id]);

        return $this->connector->parser()->parseBody($response);
    }

    /**
     * Update configuration.
     *
     * @param array<string, mixed> $data
     *
     * @return array<int|string, mixed>
     *
     * @throws NetdataException
     */
    public function update(array $data): array
    {
        $response = $this->connector->post('/api/v3/config', $data);

        return $this->connector->parser()->parseBody($response);
    }

    /**
     * Get variable values.
     *
     * @param string|null $chart
     *
     * @return array<int|string, mixed>
     *
     * @throws NetdataException
     */
    public function variable(?string $chart = null): array
    {
        $query = array_filter([
            'chart' => $chart,
        ], static fn (mixed $v): bool => $v !== null);

        $response = $this->connector->get('/api/v3/variable', $query);

        return $this->connector->parser()->parseBody($response);
    }
}
