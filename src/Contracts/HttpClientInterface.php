<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Contracts;

use DavitVardanyan\Netdata\Exceptions\NetdataException;

interface HttpClientInterface
{
    /**
     * @param string $uri
     * @param array<string, mixed> $query
     * @param array<string, string> $headers
     *
     * @return array<string, mixed>
     *
     * @throws NetdataException
     */
    public function get(string $uri, array $query = [], array $headers = []): array;

    /**
     * @param string $uri
     * @param array<string, mixed> $data
     * @param array<string, string> $headers
     *
     * @return array<string, mixed>
     *
     * @throws NetdataException
     */
    public function post(string $uri, array $data = [], array $headers = []): array;

    /**
     * @param string $uri
     * @param array<string, mixed> $query
     * @param array<string, string> $headers
     *
     * @return string
     *
     * @throws NetdataException
     */
    public function getRaw(string $uri, array $query = [], array $headers = []): string;
}
