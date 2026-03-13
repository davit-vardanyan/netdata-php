<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Resources;

use DavitVardanyan\Netdata\DTOs\Node;
use DavitVardanyan\Netdata\Exceptions\NetdataException;
use DavitVardanyan\Netdata\NetdataConnector;
use DavitVardanyan\Netdata\Support\Collection;

final class NodeResource
{
    /**
     * @param NetdataConnector $connector
     */
    public function __construct(
        private readonly NetdataConnector $connector,
    ) {
    }

    /**
     * List all nodes.
     *
     * @param string|null $scopeNodes
     * @param string|null $scopeContexts
     * @param string|null $filterNodes
     * @param string|null $filterContexts
     *
     * @return Collection<Node>
     *
     * @throws NetdataException
     */
    public function list(
        ?string $scopeNodes = null,
        ?string $scopeContexts = null,
        ?string $filterNodes = null,
        ?string $filterContexts = null,
    ): Collection {
        $query = array_filter([
            'scope_nodes' => $scopeNodes,
            'scope_contexts' => $scopeContexts,
            'filter_nodes' => $filterNodes,
            'filter_contexts' => $filterContexts,
        ], static fn (mixed $v): bool => $v !== null);

        $response = $this->connector->get('/api/v3/nodes', $query);
        $items = $this->connector->parser()->parseList($response);

        return new Collection(
            array_map(
                static fn (array $item): Node => Node::fromArray($item),
                $items,
            ),
        );
    }

    /**
     * List node instances.
     *
     * @param string|null $scopeNodes
     * @param string|null $scopeContexts
     * @param string|null $filterNodes
     * @param string|null $filterContexts
     *
     * @return array<int|string, mixed>
     *
     * @throws NetdataException
     */
    public function instances(
        ?string $scopeNodes = null,
        ?string $scopeContexts = null,
        ?string $filterNodes = null,
        ?string $filterContexts = null,
    ): array {
        $query = array_filter([
            'scope_nodes' => $scopeNodes,
            'scope_contexts' => $scopeContexts,
            'filter_nodes' => $filterNodes,
            'filter_contexts' => $filterContexts,
        ], static fn (mixed $v): bool => $v !== null);

        $response = $this->connector->get('/api/v3/node_instances', $query);

        return $this->connector->parser()->parseBody($response);
    }
}
