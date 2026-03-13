<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Resources;

use DavitVardanyan\Netdata\DTOs\AgentInfo;
use DavitVardanyan\Netdata\Exceptions\NetdataException;
use DavitVardanyan\Netdata\NetdataConnector;

final class InfoResource
{
    /**
     * @param NetdataConnector $connector
     */
    public function __construct(
        private readonly NetdataConnector $connector,
    ) {
    }

    /**
     * Get agent info.
     *
     * @return AgentInfo
     *
     * @throws NetdataException
     */
    public function get(): AgentInfo
    {
        $response = $this->connector->get('/api/v3/info');
        $body = $this->connector->parser()->parse($response);

        return AgentInfo::fromArray($body);
    }

    /**
     * Get version information.
     *
     * @return array<int|string, mixed>
     *
     * @throws NetdataException
     */
    public function versions(): array
    {
        $response = $this->connector->get('/api/v3/versions');

        return $this->connector->parser()->parseBody($response);
    }

    /**
     * Get current user information.
     *
     * @return array<int|string, mixed>
     *
     * @throws NetdataException
     */
    public function me(): array
    {
        $response = $this->connector->get('/api/v3/me');

        return $this->connector->parser()->parseBody($response);
    }

    /**
     * Get agent settings.
     *
     * @return array<int|string, mixed>
     *
     * @throws NetdataException
     */
    public function settings(): array
    {
        $response = $this->connector->get('/api/v3/settings');

        return $this->connector->parser()->parseBody($response);
    }
}
