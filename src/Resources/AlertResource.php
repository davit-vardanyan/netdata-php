<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Resources;

use DavitVardanyan\Netdata\DTOs\Alert;
use DavitVardanyan\Netdata\Exceptions\NetdataException;
use DavitVardanyan\Netdata\NetdataConnector;
use DavitVardanyan\Netdata\Support\Collection;

final class AlertResource
{
    /**
     * @param NetdataConnector $connector
     */
    public function __construct(
        private readonly NetdataConnector $connector,
    ) {
    }

    /**
     * List active alerts.
     *
     * @param string|null $scopeNodes
     * @param string|null $scopeContexts
     * @param string|null $status
     *
     * @return Collection<Alert>
     *
     * @throws NetdataException
     */
    public function list(
        ?string $scopeNodes = null,
        ?string $scopeContexts = null,
        ?string $status = null,
    ): Collection {
        $query = array_filter([
            'scope_nodes' => $scopeNodes,
            'scope_contexts' => $scopeContexts,
            'status' => $status,
            'options' => 'summary',
        ], static fn (mixed $v): bool => $v !== null);

        $response = $this->connector->get('/api/v3/alerts', $query);
        $body = $this->connector->parser()->parseBody($response);
        $items = self::resolveAlertItems($body);

        return new Collection(
            array_map(
                static fn (array $item): Alert => Alert::fromArray($item),
                $items,
            ),
        );
    }

    /**
     * Resolve alert items from the v3 response body.
     *
     * @param array<int|string, mixed> $body
     *
     * @return array<int, array<string, mixed>>
     */
    private static function resolveAlertItems(array $body): array
    {
        // v3 format: alerts are in the 'alerts' key
        if (isset($body['alerts']) && is_array($body['alerts'])) {
            /** @var array<int, array<string, mixed>> */
            return $body['alerts'];
        }

        // Fallback: try parseList-like patterns
        if (array_is_list($body)) {
            /** @var array<int, array<string, mixed>> */
            return $body;
        }

        return [];
    }

    /**
     * Get alert transitions.
     *
     * @param string|null $scopeNodes
     * @param string|null $scopeContexts
     * @param int|null $after
     * @param int|null $before
     *
     * @return array<int|string, mixed>
     *
     * @throws NetdataException
     */
    public function transitions(
        ?string $scopeNodes = null,
        ?string $scopeContexts = null,
        ?int $after = null,
        ?int $before = null,
    ): array {
        $query = array_filter([
            'scope_nodes' => $scopeNodes,
            'scope_contexts' => $scopeContexts,
            'after' => $after !== null ? (string) $after : null,
            'before' => $before !== null ? (string) $before : null,
        ], static fn (mixed $v): bool => $v !== null);

        $response = $this->connector->get('/api/v3/alert_transitions', $query);

        return $this->connector->parser()->parseBody($response);
    }

    /**
     * Get alert configuration.
     *
     * @param string|null $scopeNodes
     * @param string|null $scopeContexts
     *
     * @return array<int|string, mixed>
     *
     * @throws NetdataException
     */
    public function config(
        ?string $scopeNodes = null,
        ?string $scopeContexts = null,
    ): array {
        $query = array_filter([
            'scope_nodes' => $scopeNodes,
            'scope_contexts' => $scopeContexts,
        ], static fn (mixed $v): bool => $v !== null);

        $response = $this->connector->get('/api/v3/alert_config', $query);

        return $this->connector->parser()->parseBody($response);
    }
}
