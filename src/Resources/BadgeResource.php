<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Resources;

use DavitVardanyan\Netdata\Exceptions\NetdataException;
use DavitVardanyan\Netdata\NetdataConnector;

final class BadgeResource
{
    /**
     * @param NetdataConnector $connector
     */
    public function __construct(
        private readonly NetdataConnector $connector,
    ) {
    }

    /**
     * Get a badge SVG.
     *
     * @param string $chart
     * @param string|null $dimension
     * @param int|null $after
     * @param int|null $before
     *
     * @return string
     *
     * @throws NetdataException
     */
    public function svg(
        string $chart,
        ?string $dimension = null,
        ?int $after = null,
        ?int $before = null,
    ): string {
        $query = array_filter([
            'chart' => $chart,
            'dimension' => $dimension,
            'after' => $after !== null ? (string) $after : null,
            'before' => $before !== null ? (string) $before : null,
        ], static fn (mixed $v): bool => $v !== null);

        return $this->connector->getRaw('/api/v3/badge.svg', $query);
    }
}
