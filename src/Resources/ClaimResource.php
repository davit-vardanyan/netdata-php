<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Resources;

use DavitVardanyan\Netdata\Exceptions\NetdataException;
use DavitVardanyan\Netdata\NetdataConnector;

final class ClaimResource
{
    /**
     * @param NetdataConnector $connector
     */
    public function __construct(
        private readonly NetdataConnector $connector,
    ) {
    }

    /**
     * Get claim information.
     *
     * @return array<int|string, mixed>
     *
     * @throws NetdataException
     */
    public function info(): array
    {
        $response = $this->connector->get('/api/v3/claim');

        return $this->connector->parser()->parseBody($response);
    }

    /**
     * Submit a claim.
     *
     * @param array<string, mixed> $data
     *
     * @return array<int|string, mixed>
     *
     * @throws NetdataException
     */
    public function submit(array $data): array
    {
        $response = $this->connector->post('/api/v3/claim', $data);

        return $this->connector->parser()->parseBody($response);
    }
}
