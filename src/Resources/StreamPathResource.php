<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Resources;

use DavitVardanyan\Netdata\Exceptions\NetdataException;
use DavitVardanyan\Netdata\NetdataConnector;

final class StreamPathResource
{
    /**
     * @param NetdataConnector $connector
     */
    public function __construct(
        private readonly NetdataConnector $connector,
    ) {
    }

    /**
     * Get stream path information.
     *
     * @param string|null $scopeNodes
     *
     * @return array<int|string, mixed>
     *
     * @throws NetdataException
     */
    public function get(?string $scopeNodes = null): array
    {
        $query = array_filter([
            'scope_nodes' => $scopeNodes,
        ], static fn (mixed $v): bool => $v !== null);

        $response = $this->connector->get('/api/v3/stream_path', $query);

        return $this->connector->parser()->parseBody($response);
    }
}
