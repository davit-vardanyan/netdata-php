<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Resources;

use DavitVardanyan\Netdata\DTOs\MetricData;
use DavitVardanyan\Netdata\Enums\GroupMethod;
use DavitVardanyan\Netdata\Exceptions\NetdataException;
use DavitVardanyan\Netdata\NetdataConnector;
use DavitVardanyan\Netdata\Requests\DataQueryRequest;

final class DataResource
{
    /**
     * @param NetdataConnector $connector
     */
    public function __construct(
        private readonly NetdataConnector $connector,
    ) {
    }

    /**
     * Execute a data query.
     *
     * @param DataQueryRequest $request
     *
     * @return MetricData
     *
     * @throws NetdataException
     */
    public function query(DataQueryRequest $request): MetricData
    {
        $response = $this->connector->get('/api/v3/data', $request->toQuery());

        return MetricData::fromArray($response);
    }

    /**
     * Convenience shortcut for CPU metrics.
     *
     * @param int $afterSeconds
     *
     * @return MetricData
     *
     * @throws NetdataException
     */
    public function cpu(int $afterSeconds = -600): MetricData
    {
        $request = DataQueryRequest::make()
            ->contexts('system.cpu')
            ->after($afterSeconds)
            ->before(0)
            ->group(GroupMethod::Average);

        return $this->query($request);
    }

    /**
     * Convenience shortcut for memory metrics.
     *
     * @param int $afterSeconds
     *
     * @return MetricData
     *
     * @throws NetdataException
     */
    public function memory(int $afterSeconds = -600): MetricData
    {
        $request = DataQueryRequest::make()
            ->contexts('system.ram')
            ->after($afterSeconds)
            ->before(0)
            ->group(GroupMethod::Average);

        return $this->query($request);
    }

    /**
     * Convenience shortcut for disk metrics.
     *
     * @param int $afterSeconds
     *
     * @return MetricData
     *
     * @throws NetdataException
     */
    public function disk(int $afterSeconds = -600): MetricData
    {
        $request = DataQueryRequest::make()
            ->contexts('disk.space')
            ->after($afterSeconds)
            ->before(0)
            ->group(GroupMethod::Average);

        return $this->query($request);
    }

    /**
     * Convenience shortcut for network metrics.
     *
     * @param int $afterSeconds
     *
     * @return MetricData
     *
     * @throws NetdataException
     */
    public function network(int $afterSeconds = -600): MetricData
    {
        $request = DataQueryRequest::make()
            ->contexts('net.net')
            ->after($afterSeconds)
            ->before(0)
            ->group(GroupMethod::Average);

        return $this->query($request);
    }
}
