<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Resources;

use DavitVardanyan\Netdata\Exceptions\NetdataException;
use DavitVardanyan\Netdata\NetdataConnector;
use DavitVardanyan\Netdata\Requests\WeightsRequest;

final class WeightsResource
{
    /**
     * @param NetdataConnector $connector
     */
    public function __construct(
        private readonly NetdataConnector $connector,
    ) {
    }

    /**
     * Query metric weights.
     *
     * @param WeightsRequest $request
     *
     * @return array<int|string, mixed>
     *
     * @throws NetdataException
     */
    public function query(WeightsRequest $request): array
    {
        $response = $this->connector->get('/api/v3/weights', $request->toQuery());

        return $this->connector->parser()->parseBody($response);
    }
}
