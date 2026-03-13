<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Requests;

use DavitVardanyan\Netdata\Enums\Format;
use DavitVardanyan\Netdata\Enums\GroupMethod;
use DavitVardanyan\Netdata\Exceptions\ValidationException;

final readonly class DataQueryRequest
{
    /**
     * @param array<int, string> $scopeContexts
     * @param array<int, string> $scopeNodes
     * @param array<int, string> $scopeInstances
     * @param array<int, string> $filterDimensions
     * @param array<int, string> $filterLabels
     * @param array<int, string> $filterContexts
     * @param array<int, string> $filterNodes
     * @param array<int, string> $filterInstances
     * @param array<int, string> $filterAlerts
     * @param int $after
     * @param int $before
     * @param int $points
     * @param GroupMethod $timeGroup
     * @param string $aggregation
     * @param string $groupBy
     * @param Format $format
     * @param array<int, string> $options
     * @param int|null $tier
     * @param int|null $timeoutMs
     */
    private function __construct(
        private array $scopeContexts = [],
        private array $scopeNodes = [],
        private array $scopeInstances = [],
        private array $filterDimensions = [],
        private array $filterLabels = [],
        private array $filterContexts = [],
        private array $filterNodes = [],
        private array $filterInstances = [],
        private array $filterAlerts = [],
        private int $after = -600,
        private int $before = 0,
        private int $points = 60,
        private GroupMethod $timeGroup = GroupMethod::Average,
        private string $aggregation = 'avg',
        private string $groupBy = 'dimension',
        private Format $format = Format::Json2,
        private array $options = [],
        private ?int $tier = null,
        private ?int $timeoutMs = null,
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
        return $this->with(scopeContexts: is_array($contexts) ? $contexts : [$contexts]);
    }

    /**
     * @param string|array<int, string> $nodes
     *
     * @return static
     */
    public function nodes(string|array $nodes): static
    {
        return $this->with(scopeNodes: is_array($nodes) ? $nodes : [$nodes]);
    }

    /**
     * @param string|array<int, string> $dimensions
     *
     * @return static
     */
    public function dimensions(string|array $dimensions): static
    {
        return $this->with(filterDimensions: is_array($dimensions) ? $dimensions : [$dimensions]);
    }

    /**
     * @param string|array<int, string> $labels
     *
     * @return static
     */
    public function labels(string|array $labels): static
    {
        return $this->with(filterLabels: is_array($labels) ? $labels : [$labels]);
    }

    /**
     * @param string|array<int, string> $instances
     *
     * @return static
     */
    public function scopeInstances(string|array $instances): static
    {
        return $this->with(scopeInstances: is_array($instances) ? $instances : [$instances]);
    }

    /**
     * @param string|array<int, string> $contexts
     *
     * @return static
     */
    public function filterContexts(string|array $contexts): static
    {
        return $this->with(filterContexts: is_array($contexts) ? $contexts : [$contexts]);
    }

    /**
     * @param string|array<int, string> $nodes
     *
     * @return static
     */
    public function filterNodes(string|array $nodes): static
    {
        return $this->with(filterNodes: is_array($nodes) ? $nodes : [$nodes]);
    }

    /**
     * @param string|array<int, string> $instances
     *
     * @return static
     */
    public function filterInstances(string|array $instances): static
    {
        return $this->with(filterInstances: is_array($instances) ? $instances : [$instances]);
    }

    /**
     * @param string|array<int, string> $alerts
     *
     * @return static
     */
    public function filterAlerts(string|array $alerts): static
    {
        return $this->with(filterAlerts: is_array($alerts) ? $alerts : [$alerts]);
    }

    /**
     * @param int $after Relative seconds (negative) or unix timestamp
     *
     * @return static
     */
    public function after(int $after): static
    {
        return $this->with(after: $after);
    }

    /**
     * @param int $before Relative seconds or unix timestamp (0 = now)
     *
     * @return static
     */
    public function before(int $before): static
    {
        return $this->with(before: $before);
    }

    /**
     * @param int $points
     *
     * @return static
     */
    public function points(int $points): static
    {
        return $this->with(points: $points);
    }

    /**
     * @param GroupMethod $group
     *
     * @return static
     */
    public function group(GroupMethod $group): static
    {
        return $this->with(timeGroup: $group);
    }

    /**
     * @param string $aggregation
     *
     * @return static
     */
    public function aggregation(string $aggregation): static
    {
        return $this->with(aggregation: $aggregation);
    }

    /**
     * @param string $groupBy
     *
     * @return static
     */
    public function groupBy(string $groupBy): static
    {
        return $this->with(groupBy: $groupBy);
    }

    /**
     * @param Format $format
     *
     * @return static
     */
    public function format(Format $format): static
    {
        return $this->with(format: $format);
    }

    /**
     * @param array<int, string> $options
     *
     * @return static
     */
    public function options(array $options): static
    {
        return $this->with(options: $options);
    }

    /**
     * @param int $tier
     *
     * @return static
     */
    public function tier(int $tier): static
    {
        return $this->with(tier: $tier);
    }

    /**
     * @param int $timeoutMs
     *
     * @return static
     */
    public function timeoutMs(int $timeoutMs): static
    {
        return $this->with(timeoutMs: $timeoutMs);
    }

    /**
     * Build flat query parameters for the v3 data endpoint.
     *
     * @return array<string, string>
     *
     * @throws ValidationException
     */
    public function toQuery(): array
    {
        if ($this->scopeContexts === []) {
            throw new ValidationException('The "contexts" parameter is required for data queries.');
        }

        $query = [
            'scope_contexts' => implode('|', $this->scopeContexts),
            'format' => $this->format->value,
            'time_group' => $this->timeGroup->value,
            'after' => (string) $this->after,
            'before' => (string) $this->before,
            'points' => (string) $this->points,
            'group_by' => $this->groupBy,
            'aggregation' => $this->aggregation,
        ];

        if ($this->scopeNodes !== []) {
            $query['scope_nodes'] = implode('|', $this->scopeNodes);
        }

        if ($this->scopeInstances !== []) {
            $query['scope_instances'] = implode('|', $this->scopeInstances);
        }

        if ($this->filterDimensions !== []) {
            $query['filter_dimensions'] = implode('|', $this->filterDimensions);
        }

        if ($this->filterLabels !== []) {
            $query['filter_labels'] = implode('|', $this->filterLabels);
        }

        if ($this->filterContexts !== []) {
            $query['filter_contexts'] = implode('|', $this->filterContexts);
        }

        if ($this->filterNodes !== []) {
            $query['filter_nodes'] = implode('|', $this->filterNodes);
        }

        if ($this->filterInstances !== []) {
            $query['filter_instances'] = implode('|', $this->filterInstances);
        }

        if ($this->filterAlerts !== []) {
            $query['filter_alerts'] = implode('|', $this->filterAlerts);
        }

        if ($this->options !== []) {
            $query['options'] = implode('|', $this->options);
        }

        if ($this->tier !== null) {
            $query['tier'] = (string) $this->tier;
        }

        if ($this->timeoutMs !== null) {
            $query['timeout'] = (string) $this->timeoutMs;
        }

        return $query;
    }

    /**
     * @param array<int, string>|null $scopeContexts
     * @param array<int, string>|null $scopeNodes
     * @param array<int, string>|null $scopeInstances
     * @param array<int, string>|null $filterDimensions
     * @param array<int, string>|null $filterLabels
     * @param array<int, string>|null $filterContexts
     * @param array<int, string>|null $filterNodes
     * @param array<int, string>|null $filterInstances
     * @param array<int, string>|null $filterAlerts
     * @param int|null $after
     * @param int|null $before
     * @param int|null $points
     * @param GroupMethod|null $timeGroup
     * @param string|null $aggregation
     * @param string|null $groupBy
     * @param Format|null $format
     * @param array<int, string>|null $options
     * @param int|null $tier
     * @param int|null $timeoutMs
     *
     * @return static
     */
    private function with(
        ?array $scopeContexts = null,
        ?array $scopeNodes = null,
        ?array $scopeInstances = null,
        ?array $filterDimensions = null,
        ?array $filterLabels = null,
        ?array $filterContexts = null,
        ?array $filterNodes = null,
        ?array $filterInstances = null,
        ?array $filterAlerts = null,
        ?int $after = null,
        ?int $before = null,
        ?int $points = null,
        ?GroupMethod $timeGroup = null,
        ?string $aggregation = null,
        ?string $groupBy = null,
        ?Format $format = null,
        ?array $options = null,
        ?int $tier = null,
        ?int $timeoutMs = null,
    ): static {
        return new static(
            scopeContexts: $scopeContexts ?? $this->scopeContexts,
            scopeNodes: $scopeNodes ?? $this->scopeNodes,
            scopeInstances: $scopeInstances ?? $this->scopeInstances,
            filterDimensions: $filterDimensions ?? $this->filterDimensions,
            filterLabels: $filterLabels ?? $this->filterLabels,
            filterContexts: $filterContexts ?? $this->filterContexts,
            filterNodes: $filterNodes ?? $this->filterNodes,
            filterInstances: $filterInstances ?? $this->filterInstances,
            filterAlerts: $filterAlerts ?? $this->filterAlerts,
            after: $after ?? $this->after,
            before: $before ?? $this->before,
            points: $points ?? $this->points,
            timeGroup: $timeGroup ?? $this->timeGroup,
            aggregation: $aggregation ?? $this->aggregation,
            groupBy: $groupBy ?? $this->groupBy,
            format: $format ?? $this->format,
            options: $options ?? $this->options,
            tier: $tier ?? $this->tier,
            timeoutMs: $timeoutMs ?? $this->timeoutMs,
        );
    }
}
