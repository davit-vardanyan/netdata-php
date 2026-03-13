<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Resources;

use DavitVardanyan\Netdata\Exceptions\NetdataException;
use DavitVardanyan\Netdata\NetdataConnector;

final class FunctionResource
{
    /**
     * @param NetdataConnector $connector
     */
    public function __construct(
        private readonly NetdataConnector $connector,
    ) {
    }

    /**
     * List available functions.
     *
     * @param string|null $scopeNodes
     *
     * @return array<int|string, mixed>
     *
     * @throws NetdataException
     */
    public function list(?string $scopeNodes = null): array
    {
        $query = array_filter([
            'scope_nodes' => $scopeNodes,
        ], static fn (mixed $v): bool => $v !== null);

        $response = $this->connector->get('/api/v3/functions', $query);

        return $this->connector->parser()->parseBody($response);
    }

    /**
     * Execute a function.
     *
     * @param string $name
     * @param string|null $scopeNodes
     * @param array<string, mixed> $params
     *
     * @return array<int|string, mixed>
     *
     * @throws NetdataException
     */
    public function execute(string $name, ?string $scopeNodes = null, array $params = []): array
    {
        $query = array_filter([
            'function' => $name,
            'scope_nodes' => $scopeNodes,
        ], static fn (mixed $v): bool => $v !== null);

        $query = array_merge($query, $params);

        $response = $this->connector->get('/api/v3/function', $query);

        return $this->connector->parser()->parseBody($response);
    }
}
