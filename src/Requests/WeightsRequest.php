<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Requests;

use DavitVardanyan\Netdata\Enums\WeightsMethod;

final readonly class WeightsRequest
{
    /**
     * @param array<int, string> $contexts
     * @param array<int, string> $nodes
     * @param int $after
     * @param int $before
     * @param WeightsMethod $method
     * @param int|null $baselineAfter
     * @param int|null $baselineBefore
     */
    private function __construct(
        private array $contexts = [],
        private array $nodes = [],
        private int $after = -600,
        private int $before = 0,
        private WeightsMethod $method = WeightsMethod::Ks2,
        private ?int $baselineAfter = null,
        private ?int $baselineBefore = null,
    ) {
    }

    /**
     * @return static
     */
    public static function make(): static
    {
        return new static();
    }

    /**
     * @param string|array<int, string> $contexts
     *
     * @return static
     */
    public function contexts(string|array $contexts): static
    {
        return new static(
            contexts: is_array($contexts) ? $contexts : [$contexts],
            nodes: $this->nodes,
            after: $this->after,
            before: $this->before,
            method: $this->method,
            baselineAfter: $this->baselineAfter,
            baselineBefore: $this->baselineBefore,
        );
    }

    /**
     * @param string|array<int, string> $nodes
     *
     * @return static
     */
    public function nodes(string|array $nodes): static
    {
        return new static(
            contexts: $this->contexts,
            nodes: is_array($nodes) ? $nodes : [$nodes],
            after: $this->after,
            before: $this->before,
            method: $this->method,
            baselineAfter: $this->baselineAfter,
            baselineBefore: $this->baselineBefore,
        );
    }

    /**
     * @param int $after
     *
     * @return static
     */
    public function after(int $after): static
    {
        return new static(
            contexts: $this->contexts,
            nodes: $this->nodes,
            after: $after,
            before: $this->before,
            method: $this->method,
            baselineAfter: $this->baselineAfter,
            baselineBefore: $this->baselineBefore,
        );
    }

    /**
     * @param int $before
     *
     * @return static
     */
    public function before(int $before): static
    {
        return new static(
            contexts: $this->contexts,
            nodes: $this->nodes,
            after: $this->after,
            before: $before,
            method: $this->method,
            baselineAfter: $this->baselineAfter,
            baselineBefore: $this->baselineBefore,
        );
    }

    /**
     * @param WeightsMethod $method
     *
     * @return static
     */
    public function method(WeightsMethod $method): static
    {
        return new static(
            contexts: $this->contexts,
            nodes: $this->nodes,
            after: $this->after,
            before: $this->before,
            method: $method,
            baselineAfter: $this->baselineAfter,
            baselineBefore: $this->baselineBefore,
        );
    }

    /**
     * @param int $after
     * @param int $before
     *
     * @return static
     */
    public function baseline(int $after, int $before): static
    {
        return new static(
            contexts: $this->contexts,
            nodes: $this->nodes,
            after: $this->after,
            before: $this->before,
            method: $this->method,
            baselineAfter: $after,
            baselineBefore: $before,
        );
    }

    /**
     * @return array<string, string>
     */
    public function toQuery(): array
    {
        $query = [
            'method' => $this->method->value,
            'after' => (string) $this->after,
            'before' => (string) $this->before,
        ];

        if ($this->contexts !== []) {
            $query['scope_contexts'] = implode('|', $this->contexts);
        }

        if ($this->nodes !== []) {
            $query['scope_nodes'] = implode('|', $this->nodes);
        }

        if ($this->baselineAfter !== null) {
            $query['baseline_after'] = (string) $this->baselineAfter;
        }

        if ($this->baselineBefore !== null) {
            $query['baseline_before'] = (string) $this->baselineBefore;
        }

        return $query;
    }
}
