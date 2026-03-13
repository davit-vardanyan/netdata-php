<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata;

use DavitVardanyan\Netdata\Contracts\HttpClientInterface;
use DavitVardanyan\Netdata\Exceptions\ApiException;
use DavitVardanyan\Netdata\Exceptions\AuthenticationException;
use DavitVardanyan\Netdata\Exceptions\NetdataException;
use DavitVardanyan\Netdata\Exceptions\NotFoundException;
use DavitVardanyan\Netdata\Exceptions\RateLimitException;
use DavitVardanyan\Netdata\Exceptions\ValidationException;
use DavitVardanyan\Netdata\Support\Config;
use DavitVardanyan\Netdata\Support\ResponseParser;
use DavitVardanyan\Netdata\Support\RetryHandler;
use Psr\Log\LoggerInterface;

final class NetdataConnector
{
    private readonly RetryHandler $retryHandler;
    private readonly ResponseParser $responseParser;

    /**
     * @param Config $config
     * @param HttpClientInterface $httpClient
     * @param LoggerInterface|null $logger
     */
    public function __construct(
        private readonly Config $config,
        private readonly HttpClientInterface $httpClient,
        private readonly ?LoggerInterface $logger = null,
    ) {
        $this->retryHandler = new RetryHandler(
            maxRetries: $config->maxRetries,
            baseDelayMs: $config->retryBaseDelayMs,
            logger: $logger,
        );
        $this->responseParser = new ResponseParser();
    }

    /**
     * @param string $uri
     * @param array<string, mixed> $query
     *
     * @return array<string, mixed>
     *
     * @throws NetdataException
     */
    public function get(string $uri, array $query = []): array
    {
        return $this->request('GET', $uri, $query);
    }

    /**
     * @param string $uri
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     *
     * @throws NetdataException
     */
    public function post(string $uri, array $data = []): array
    {
        return $this->request('POST', $uri, $data);
    }

    /**
     * @param string $uri
     * @param array<string, mixed> $query
     *
     * @return string
     *
     * @throws NetdataException
     */
    public function getRaw(string $uri, array $query = []): string
    {
        $fullUri = rtrim($this->config->baseUrl, '/') . '/' . ltrim($uri, '/');
        $headers = $this->buildHeaders();

        $this->logger?->debug('Netdata API raw request', [
            'uri' => $fullUri,
            'query' => $query,
        ]);

        return $this->httpClient->getRaw($fullUri, $query, $headers);
    }

    /**
     * @return ResponseParser
     */
    public function parser(): ResponseParser
    {
        return $this->responseParser;
    }

    /**
     * @param string $method
     * @param string $uri
     * @param array<string, mixed> $params
     *
     * @return array<string, mixed>
     *
     * @throws NetdataException
     */
    private function request(string $method, string $uri, array $params = []): array
    {
        $fullUri = rtrim($this->config->baseUrl, '/') . '/' . ltrim($uri, '/');
        $headers = $this->buildHeaders();

        $this->logger?->debug('Netdata API request', [
            'method' => $method,
            'uri' => $fullUri,
            'params' => $params,
        ]);

        /** @var array<string, mixed> $response */
        $response = $this->retryHandler->execute(function () use ($method, $fullUri, $params, $headers): array {
            $response = match ($method) {
                'POST' => $this->httpClient->post($fullUri, $params, $headers),
                default => $this->httpClient->get($fullUri, $params, $headers),
            };

            $statusCode = $this->responseParser->getStatusCode($response);
            $this->checkForErrors($statusCode, $response);

            return $response;
        });

        $this->logger?->debug('Netdata API response', [
            'status' => $this->responseParser->getStatusCode($response),
            'uri' => $fullUri,
        ]);

        return $response;
    }

    /**
     * @return array<string, string>
     */
    private function buildHeaders(): array
    {
        return [
            'Authorization' => 'Bearer ' . $this->config->token,
            'Accept' => 'application/json',
        ];
    }

    /**
     * @param int $statusCode
     * @param array<string, mixed> $response
     *
     * @return void
     *
     * @throws NetdataException
     */
    private function checkForErrors(int $statusCode, array $response): void
    {
        if ($statusCode >= 200 && $statusCode < 300) {
            return;
        }

        $rawBody = $response['body'] ?? null;
        /** @var array<string, mixed>|null $body */
        $body = is_array($rawBody) ? $rawBody : null;
        $message = 'API request failed';

        if ($body !== null && array_key_exists('message', $body) && is_string($body['message'])) {
            $message = $body['message'];
        } elseif ($body !== null && array_key_exists('error', $body) && is_string($body['error'])) {
            $message = $body['error'];
        }

        match ($statusCode) {
            401 => throw new AuthenticationException(
                message: $message,
                code: $statusCode,
                responseBody: $body,
            ),
            404 => throw new NotFoundException(
                message: $message,
                code: $statusCode,
                responseBody: $body,
            ),
            422 => throw new ValidationException(
                message: $message,
                code: $statusCode,
                responseBody: $body,
            ),
            429 => throw new RateLimitException(
                message: $message,
                code: $statusCode,
                responseBody: $body,
                retryAfter: $this->parseRetryAfter($response),
            ),
            default => throw new ApiException(
                message: $message,
                code: $statusCode,
                responseBody: $body,
            ),
        };
    }

    /**
     * @param array<string, mixed> $response
     *
     * @return int|null
     */
    private function parseRetryAfter(array $response): ?int
    {
        $headers = $this->responseParser->getHeaders($response);
        $retryAfter = $headers['retry-after'] ?? null;

        if ($retryAfter === null) {
            return null;
        }

        return (int) $retryAfter;
    }
}
