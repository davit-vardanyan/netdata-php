<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\HttpClient;

use DavitVardanyan\Netdata\Contracts\HttpClientInterface;
use DavitVardanyan\Netdata\Exceptions\ApiException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

final class GuzzleHttpClient implements HttpClientInterface
{
    private readonly Client $client;

    /**
     * @param int $connectTimeout Connection timeout in seconds
     * @param int $readTimeout Read timeout in seconds
     */
    public function __construct(
        int $connectTimeout = 30,
        int $readTimeout = 60,
    ) {
        $this->client = new Client([
            'connect_timeout' => $connectTimeout,
            'timeout' => $readTimeout,
            'http_errors' => false,
        ]);
    }

    /**
     * @param string $uri
     * @param array<string, mixed> $query
     * @param array<string, string> $headers
     *
     * @return array<string, mixed>
     *
     * @throws ApiException
     */
    public function get(string $uri, array $query = [], array $headers = []): array
    {
        try {
            $response = $this->client->get($uri, [
                'query' => $query,
                'headers' => $headers,
            ]);

            return $this->parseJsonResponse($response);
        } catch (GuzzleException $e) {
            throw new ApiException(
                message: 'HTTP request failed: ' . $e->getMessage(),
                code: $e->getCode(),
                previous: $e,
            );
        }
    }

    /**
     * @param string $uri
     * @param array<string, mixed> $data
     * @param array<string, string> $headers
     *
     * @return array<string, mixed>
     *
     * @throws ApiException
     */
    public function post(string $uri, array $data = [], array $headers = []): array
    {
        try {
            $response = $this->client->post($uri, [
                'json' => $data,
                'headers' => $headers,
            ]);

            return $this->parseJsonResponse($response);
        } catch (GuzzleException $e) {
            throw new ApiException(
                message: 'HTTP request failed: ' . $e->getMessage(),
                code: $e->getCode(),
                previous: $e,
            );
        }
    }

    /**
     * @param string $uri
     * @param array<string, mixed> $query
     * @param array<string, string> $headers
     *
     * @return string
     *
     * @throws ApiException
     */
    public function getRaw(string $uri, array $query = [], array $headers = []): string
    {
        try {
            $response = $this->client->get($uri, [
                'query' => $query,
                'headers' => $headers,
            ]);

            return (string) $response->getBody();
        } catch (GuzzleException $e) {
            throw new ApiException(
                message: 'HTTP request failed: ' . $e->getMessage(),
                code: $e->getCode(),
                previous: $e,
            );
        }
    }

    /**
     * @param \Psr\Http\Message\ResponseInterface $response
     *
     * @return array<string, mixed>
     *
     * @throws ApiException
     */
    private function parseJsonResponse(\Psr\Http\Message\ResponseInterface $response): array
    {
        $statusCode = $response->getStatusCode();
        $body = (string) $response->getBody();
        $headers = $this->flattenHeaders($response->getHeaders());

        try {
            /** @var array<string, mixed> $decoded */
            $decoded = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new ApiException(
                message: "HTTP {$statusCode}: Expected JSON response but got non-JSON body (Content-Type: "
                    . ($headers['content-type'] ?? 'unknown') . ')',
                code: $statusCode,
                previous: $e,
            );
        }

        return [
            'status' => $statusCode,
            'headers' => $headers,
            'body' => $decoded,
        ];
    }

    /**
     * @param array<string, array<int, string>> $headers
     *
     * @return array<string, string>
     */
    private function flattenHeaders(array $headers): array
    {
        $flat = [];
        foreach ($headers as $name => $values) {
            $flat[strtolower($name)] = implode(', ', $values);
        }

        return $flat;
    }
}
