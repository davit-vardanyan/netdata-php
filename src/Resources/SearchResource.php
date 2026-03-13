<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Resources;

use DavitVardanyan\Netdata\Exceptions\NetdataException;
use DavitVardanyan\Netdata\NetdataConnector;

final class SearchResource
{
    /**
     * @param NetdataConnector $connector
     */
    public function __construct(
        private readonly NetdataConnector $connector,
    ) {
    }

    /**
     * Search metrics, nodes, and contexts.
     *
     * @param string $q
     * @param string|null $scopeNodes
     *
     * @return array<int|string, mixed>
     *
     * @throws NetdataException
     */
    public function query(string $q, ?string $scopeNodes = null): array
    {
        $query = array_filter([
            'q' => $q,
            'scope_nodes' => $scopeNodes,
        ], static fn (mixed $v): bool => $v !== null);

        $response = $this->connector->get('/api/v3/q', $query);

        return $this->connector->parser()->parseBody($response);
    }
}
