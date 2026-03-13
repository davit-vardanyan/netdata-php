<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Resources;

use DavitVardanyan\Netdata\Enums\AllMetricsFormat;
use DavitVardanyan\Netdata\Exceptions\NetdataException;
use DavitVardanyan\Netdata\NetdataConnector;

final class AllMetricsResource
{
    /**
     * @param NetdataConnector $connector
     */
    public function __construct(
        private readonly NetdataConnector $connector,
    ) {
    }

    /**
     * Get all metrics in the specified format.
     *
     * @param AllMetricsFormat $format
     * @param string|null $scopeNodes
     *
     * @return string
     *
     * @throws NetdataException
     */
    public function get(AllMetricsFormat $format = AllMetricsFormat::Prometheus, ?string $scopeNodes = null): string
    {
        $query = array_filter([
            'format' => $format->value,
            'scope_nodes' => $scopeNodes,
        ], static fn (mixed $v): bool => $v !== null);

        return $this->connector->getRaw('/api/v3/allmetrics', $query);
    }
}
