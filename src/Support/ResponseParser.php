<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Support;

final class ResponseParser
{
    /**
     * Parse a raw API response and extract the body as a keyed array.
     *
     * @param array<string, mixed> $response
     *
     * @return array<string, mixed>
     */
    public function parse(array $response): array
    {
        $body = $response['body'] ?? [];

        if (!is_array($body)) {
            return [];
        }

        /** @var array<string, mixed> */
        return $body;
    }

    /**
     * Parse a raw API response body, which may be a list or a keyed array.
     *
     * @param array<string, mixed> $response
     *
     * @return array<int|string, mixed>
     */
    public function parseBody(array $response): array
    {
        $body = $response['body'] ?? [];

        if (!is_array($body)) {
            return [];
        }

        return $body;
    }

    /**
     * Parse a list response, handling common Netdata API patterns.
     *
     * @param array<string, mixed> $response
     * @param string|null $key Optional key to extract from the body
     *
     * @return array<int, array<string, mixed>>
     */
    public function parseList(array $response, ?string $key = null): array
    {
        $body = $this->parseBody($response);

        if ($key !== null && isset($body[$key]) && is_array($body[$key])) {
            /** @var array<int, array<string, mixed>> */
            return $body[$key];
        }

        // If the body itself is a sequential array, return it directly
        if ($body !== [] && array_is_list($body)) {
            /** @var array<int, array<string, mixed>> */
            return $body;
        }

        // Try common Netdata API response patterns
        foreach (['data', 'result', 'results', 'items', 'nodes', 'spaces', 'contexts', 'alerts'] as $possibleKey) {
            if (isset($body[$possibleKey]) && is_array($body[$possibleKey])) {
                /** @var array<int, array<string, mixed>> */
                return $body[$possibleKey];
            }
        }

        // Return empty array if nothing matched
        return [];
    }

    /**
     * Extract the HTTP status code from the response.
     *
     * @param array<string, mixed> $response
     *
     * @return int
     */
    public function getStatusCode(array $response): int
    {
        $status = $response['status'] ?? 0;

        if (is_int($status)) {
            return $status;
        }

        if (is_string($status) || is_float($status)) {
            return (int) $status;
        }

        return 0;
    }

    /**
     * Extract headers from the response.
     *
     * @param array<string, mixed> $response
     *
     * @return array<string, string>
     */
    public function getHeaders(array $response): array
    {
        $headers = $response['headers'] ?? [];

        if (!is_array($headers)) {
            return [];
        }

        /** @var array<string, string> $result */
        $result = [];
        foreach ($headers as $name => $value) {
            if (is_string($name) && is_string($value)) {
                $result[$name] = $value;
            }
        }

        return $result;
    }
}
