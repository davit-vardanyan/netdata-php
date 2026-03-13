# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-03-05

### Added

- `NetdataClient` main entry point with 13 lazy-loaded resource accessors
- `NetdataClient::make()` factory for quick setup with token
- 13 resource classes covering 22 Netdata API v3 endpoints:
  - `DataResource` — `/api/v3/data` with convenience shortcuts (`cpu()`, `memory()`, `disk()`, `network()`)
  - `WeightsResource` — `/api/v3/weights`
  - `ContextResource` — `/api/v3/contexts`, `/api/v3/context` (handles v3 keyed object format)
  - `NodeResource` — `/api/v3/nodes`, `/api/v3/node_instances`
  - `AlertResource` — `/api/v3/alerts` (with `options=summary`), `/api/v3/alert_transitions`, `/api/v3/alert_config`
  - `FunctionResource` — `/api/v3/functions`, `/api/v3/function`
  - `InfoResource` — `/api/v3/info`, `/api/v3/versions`, `/api/v3/me`, `/api/v3/settings`
  - `SearchResource` — `/api/v3/q`
  - `BadgeResource` — `/api/v3/badge.svg`
  - `AllMetricsResource` — `/api/v3/allmetrics`
  - `ConfigResource` — `/api/v3/config`, `/api/v3/variable`
  - `StreamPathResource` — `/api/v3/stream_path`
  - `ClaimResource` — `/api/v3/claim`
- `DataQueryRequest` immutable fluent builder with flat query params and pipe-separated multi-values
- `WeightsRequest` immutable fluent builder for weights endpoint with baseline support
- Rich DTOs with v3 response format support:
  - `Node` — parses v3 abbreviated keys (`nd`, `nm`, `mg`, `v`) and nested objects (`os`, `hw`, `os.kernel`)
  - `MetricData` — parses v3 json2 format (`[timestamp, [value, arp, pa], ...]`) with `view.after`/`view.before`
  - `Alert` — parses v3 summary format (`nm`, `sum`, `cr`/`wr`/`cl` status counts, `ctx`)
  - `Context` — parses v3 keyed object format (`{"system.cpu": {"family": "cpu", ...}}`)
  - `AgentInfo` — parses v3 nested agent format (`agents[0].application.package.version`, etc.)
- `MetricData` analysis methods: `dimension()`, `latest()`, `average()`, `max()`, `min()`, `sum()`, `toTimeSeries()`, `isEmpty()`
- Lightweight typed `Collection<T>` class
- Enums: `AlertStatus`, `Format`, `GroupMethod`, `WeightsMethod`, `AllMetricsFormat`
- `NetdataConnector` with bearer token auth, retry logic, and exception mapping
- `NetdataConnector::getRaw()` for non-JSON responses (badges, allmetrics)
- `RetryHandler` with exponential backoff and jitter
- `GuzzleHttpClient` default HTTP implementation with `getRaw()` support and informative error messages (includes HTTP status and content-type on parse failures)
- Swappable HTTP client via `HttpClientInterface`
- Optional PSR-3 logger support
- `NetdataFake` testing helper with convenience methods: `fakeData()`, `fakeNodes()`, `fakeAlerts()`, `fakeContexts()`, `fakeWeights()`, `fakeInfo()`, `fakeFunctions()`, `fakeSearch()`, `fakeRawResponse()`, `fakeResponse()`
- Call assertion methods: `assertCalled()`, `assertCalledTimes()`, `assertNothingSent()`
- Full exception hierarchy: `AuthenticationException` (401), `NotFoundException` (404), `ValidationException` (422), `RateLimitException` (429, with `retryAfter`), `ApiException` (5xx) — all extending `NetdataException`
- Comprehensive test suite (136 tests, 323 assertions)
- PHPStan level 9 compliance
- PSR-12 code style compliance
