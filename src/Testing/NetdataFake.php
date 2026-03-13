<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Testing;

use DavitVardanyan\Netdata\Contracts\HttpClientInterface;
use DavitVardanyan\Netdata\NetdataClient;
use DavitVardanyan\Netdata\Support\Config;
use PHPUnit\Framework\Assert;

final class NetdataFake implements HttpClientInterface
{
    /** @var array<string, array{body: array<int|string, mixed>, status: int}> */
    private array $responses = [];

    /** @var array<string, string> */
    private array $rawResponses = [];

    /** @var array<int, array{method: string, uri: string, query: array<string, mixed>}> */
    private array $recordedCalls = [];

    /**
     * @return static
     */
    public static function create(): static
    {
        return new static();
    }

    /**
     * Register a fake response for a URI pattern.
     *
     * @param string $uriPattern
     * @param array<int|string, mixed> $responseBody
     * @param int $statusCode
     *
     * @return static
     */
    /**
     * @phpstan-param array<int|string, mixed> $responseBody
     */
    public function fakeResponse(string $uriPattern, array $responseBody, int $statusCode = 200): static
    {
        $this->responses[$uriPattern] = [
            'body' => $responseBody,
            'status' => $statusCode,
        ];

        return $this;
    }

    /**
     * Register a fake raw response for a URI pattern.
     *
     * @param string $uriPattern
     * @param string $content
     *
     * @return static
     */
    public function fakeRawResponse(string $uriPattern, string $content): static
    {
        $this->rawResponses[$uriPattern] = $content;

        return $this;
    }

    /**
     * Convenience: fake data query response.
     *
     * @param array<string, mixed> $data
     *
     * @return static
     */
    public function fakeData(array $data): static
    {
        return $this->fakeResponse('/api/v3/data', $data);
    }

    /**
     * Convenience: fake nodes list.
     *
     * @param array<int, array<string, mixed>> $nodes
     *
     * @return static
     */
    public function fakeNodes(array $nodes): static
    {
        return $this->fakeResponse('/api/v3/nodes', $nodes);
    }

    /**
     * Convenience: fake alerts list.
     *
     * @param array<int|string, mixed> $alerts
     *
     * @return static
     */
    public function fakeAlerts(array $alerts): static
    {
        return $this->fakeResponse('/api/v3/alerts', $alerts);
    }

    /**
     * Convenience: fake contexts list.
     *
     * @param array<int|string, mixed> $contexts
     *
     * @return static
     */
    public function fakeContexts(array $contexts): static
    {
        return $this->fakeResponse('/api/v3/contexts', $contexts);
    }

    /**
     * Convenience: fake weights response.
     *
     * @param array<string, mixed> $weights
     *
     * @return static
     */
    public function fakeWeights(array $weights): static
    {
        return $this->fakeResponse('/api/v3/weights', $weights);
    }

    /**
     * Convenience: fake info response.
     *
     * @param array<string, mixed> $info
     *
     * @return static
     */
    public function fakeInfo(array $info): static
    {
        return $this->fakeResponse('/api/v3/info', $info);
    }

    /**
     * Convenience: fake functions list.
     *
     * @param array<string, mixed> $functions
     *
     * @return static
     */
    public function fakeFunctions(array $functions): static
    {
        return $this->fakeResponse('/api/v3/functions', $functions);
    }

    /**
     * Convenience: fake search response.
     *
     * @param array<string, mixed> $results
     *
     * @return static
     */
    public function fakeSearch(array $results): static
    {
        return $this->fakeResponse('/api/v3/q', $results);
    }

    /**
     * Build a NetdataClient that uses this fake.
     *
     * @return NetdataClient
     */
    public function toClient(): NetdataClient
    {
        return new NetdataClient(
            config: new Config(token: 'fake-token'),
            httpClient: $this,
        );
    }

    /**
     * Assert that a specific URI was called.
     *
     * @param string $uriPattern
     *
     * @return void
     */
    public function assertCalled(string $uriPattern): void
    {
        $found = false;
        foreach ($this->recordedCalls as $call) {
            if (str_contains($call['uri'], $uriPattern)) {
                $found = true;

                break;
            }
        }

        Assert::assertTrue($found, "Expected URI pattern '{$uriPattern}' was not called.");
    }

    /**
     * Assert that a URI was called N times.
     *
     * @param string $uriPattern
     * @param int $times
     *
     * @return void
     */
    public function assertCalledTimes(string $uriPattern, int $times): void
    {
        $count = 0;
        foreach ($this->recordedCalls as $call) {
            if (str_contains($call['uri'], $uriPattern)) {
                $count++;
            }
        }

        Assert::assertSame(
            $times,
            $count,
            "Expected URI pattern '{$uriPattern}' to be called {$times} times, but was called {$count} times.",
        );
    }

    /**
     * Assert no calls were made.
     *
     * @return void
     */
    public function assertNothingSent(): void
    {
        Assert::assertEmpty($this->recordedCalls, 'Expected no API calls, but some were recorded.');
    }

    /**
     * @param string $uri
     * @param array<string, mixed> $query
     * @param array<string, string> $headers
     *
     * @return array<string, mixed>
     */
    public function get(string $uri, array $query = [], array $headers = []): array
    {
        $this->recordedCalls[] = [
            'method' => 'GET',
            'uri' => $uri,
            'query' => $query,
        ];

        return $this->resolveResponse($uri);
    }

    /**
     * @param string $uri
     * @param array<string, mixed> $data
     * @param array<string, string> $headers
     *
     * @return array<string, mixed>
     */
    public function post(string $uri, array $data = [], array $headers = []): array
    {
        $this->recordedCalls[] = [
            'method' => 'POST',
            'uri' => $uri,
            'query' => $data,
        ];

        return $this->resolveResponse($uri);
    }

    /**
     * @param string $uri
     * @param array<string, mixed> $query
     * @param array<string, string> $headers
     *
     * @return string
     */
    public function getRaw(string $uri, array $query = [], array $headers = []): string
    {
        $this->recordedCalls[] = [
            'method' => 'GET_RAW',
            'uri' => $uri,
            'query' => $query,
        ];

        return $this->resolveRawResponse($uri);
    }

    /**
     * @param string $uri
     *
     * @return array<string, mixed>
     */
    private function resolveResponse(string $uri): array
    {
        foreach ($this->responses as $pattern => $response) {
            if (str_contains($uri, $pattern)) {
                return [
                    'status' => $response['status'],
                    'headers' => [],
                    'body' => $response['body'],
                ];
            }
        }

        return [
            'status' => 200,
            'headers' => [],
            'body' => [],
        ];
    }

    /**
     * @param string $uri
     *
     * @return string
     */
    private function resolveRawResponse(string $uri): string
    {
        foreach ($this->rawResponses as $pattern => $content) {
            if (str_contains($uri, $pattern)) {
                return $content;
            }
        }

        return '';
    }
}
