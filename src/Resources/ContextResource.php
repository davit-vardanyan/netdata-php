<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Resources;

use DavitVardanyan\Netdata\DTOs\Context;
use DavitVardanyan\Netdata\Exceptions\NetdataException;
use DavitVardanyan\Netdata\NetdataConnector;
use DavitVardanyan\Netdata\Support\Collection;

final class ContextResource
{
    /**
     * @param NetdataConnector $connector
     */
    public function __construct(
        private readonly NetdataConnector $connector,
    ) {
    }

    /**
     * List available contexts.
     *
     * @param string|null $scopeNodes
     * @param string|null $scopeContexts
     *
     * @return Collection<Context>
     *
     * @throws NetdataException
     */
    public function list(
        ?string $scopeNodes = null,
        ?string $scopeContexts = null,
    ): Collection {
        $query = array_filter([
            'scope_nodes' => $scopeNodes,
            'scope_contexts' => $scopeContexts,
        ], static fn (mixed $v): bool => $v !== null);

        $response = $this->connector->get('/api/v3/contexts', $query);
        $body = $this->connector->parser()->parseBody($response);

        $items = $this->resolveContextItems($body);

        return new Collection(
            array_map(
                static fn (array $item): Context => Context::fromArray($item),
                $items,
            ),
        );
    }

    /**
     * Resolve context items from the API response body.
     *
     * Handles both v3 keyed object format (contexts as keys) and
     * sequential array format.
     *
     * @param array<int|string, mixed> $body
     *
     * @return array<int, array<string, mixed>>
     */
    private function resolveContextItems(array $body): array
    {
        // Check for v3 keyed format: {"contexts": {"system.cpu": {...}, ...}}
        if (isset($body['contexts']) && is_array($body['contexts'])) {
            $contexts = $body['contexts'];

            // If it's a keyed object (not a sequential array), convert it
            if ($contexts !== [] && !array_is_list($contexts)) {
                $items = [];
                foreach ($contexts as $contextId => $contextData) {
                    if (is_array($contextData)) {
                        $contextData['id'] = (string) $contextId;
                        $items[] = $contextData;
                    }
                }

                /** @var array<int, array<string, mixed>> */
                return $items;
            }

            // Sequential array under "contexts" key
            /** @var array<int, array<string, mixed>> */
            return $contexts;
        }

        // If the body itself is a sequential array, return it directly
        if ($body !== [] && array_is_list($body)) {
            /** @var array<int, array<string, mixed>> */
            return $body;
        }

        return [];
    }

    /**
     * Get a single context by name.
     *
     * @param string $context
     * @param string|null $scopeNodes
     *
     * @return Context
     *
     * @throws NetdataException
     */
    public function get(string $context, ?string $scopeNodes = null): Context
    {
        $query = array_filter([
            'context' => $context,
            'scope_nodes' => $scopeNodes,
        ], static fn (mixed $v): bool => $v !== null);

        $response = $this->connector->get('/api/v3/context', $query);
        $body = $this->connector->parser()->parse($response);

        return Context::fromArray($body);
    }
}
