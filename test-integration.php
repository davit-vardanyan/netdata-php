<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use DavitVardanyan\Netdata\NetdataClient;
use DavitVardanyan\Netdata\Support\Config;
use DavitVardanyan\Netdata\Requests\DataQueryRequest;
use DavitVardanyan\Netdata\Enums\GroupMethod;

// Load .env
$env = parse_ini_file(__DIR__ . '/.env');
$token = $env['API_TOKEN'] ?? null;
$baseUrl = $env['BASE_URL'] ?? 'https://london.my-netdata.io';

// Token is optional for agent endpoints
$client = new NetdataClient(
    config: new Config(
        token: $token ?: '',
        baseUrl: $baseUrl,
    ),
);

echo "=== Netdata PHP SDK Integration Test ===\n";
echo "Base URL: {$baseUrl}\n\n";

$passed = 0;
$failed = 0;

function section(string $name, callable $fn): void
{
    global $passed, $failed;
    echo "--- {$name} ---\n";
    try {
        $fn();
        $passed++;
        echo "  [OK]\n";
    } catch (\Throwable $e) {
        $failed++;
        echo "  [FAIL] {$e->getMessage()}\n";
    }
    echo "\n";
}

// 1. List Nodes
section('Nodes', function () use ($client) {
    $nodes = $client->nodes()->list();
    echo "  Found {$nodes->count()} node(s)\n";
    foreach ($nodes as $node) {
        echo "  - {$node->name} (ID: {$node->id}, OS: {$node->os})\n";
    }
    assert($nodes->count() > 0, 'Expected at least one node');
});

// 2. List Contexts
section('Contexts', function () use ($client) {
    $contexts = $client->contexts()->list();
    echo "  Found {$contexts->count()} context(s)\n";
    $i = 0;
    foreach ($contexts as $ctx) {
        if ($i++ >= 5) {
            echo "  ... and " . ($contexts->count() - 5) . " more\n";
            break;
        }
        echo "  - {$ctx->id} ({$ctx->family}) - {$ctx->units}\n";
    }
    assert($contexts->count() > 0, 'Expected at least one context');
});

// 3. Query CPU Data
section('CPU Metrics', function () use ($client) {
    $cpu = $client->data()->cpu();
    echo "  Labels: " . implode(', ', $cpu->labels) . "\n";
    echo "  Points: {$cpu->points}\n";
    assert(!$cpu->isEmpty(), 'Expected non-empty CPU data');
    if (!$cpu->isEmpty()) {
        foreach (array_slice($cpu->labels, 0, 3) as $label) {
            $latest = $cpu->latest($label);
            $avg = round($cpu->average($label), 2);
            echo "  - {$label}: latest={$latest}, avg={$avg}\n";
        }
    }
});

// 4. Custom Data Query
section('Custom Query (system.cpu, 1h, 10 pts)', function () use ($client) {
    $request = DataQueryRequest::make()
        ->contexts('system.cpu')
        ->after(-3600)
        ->before(0)
        ->points(10)
        ->group(GroupMethod::Average);

    $data = $client->data()->query($request);
    echo "  Labels: " . implode(', ', $data->labels) . "\n";
    echo "  Points: {$data->points}\n";
    assert(!$data->isEmpty(), 'Expected non-empty data');
});

// 5. Alerts
section('Alerts', function () use ($client) {
    $alerts = $client->alerts()->list();
    echo "  Found {$alerts->count()} alert(s)\n";
    $i = 0;
    foreach ($alerts as $alert) {
        if ($i++ >= 5) {
            echo "  ... and " . ($alerts->count() - 5) . " more\n";
            break;
        }
        echo "  - {$alert->name}: {$alert->status->value} ({$alert->chart})\n";
    }
});

// 6. Search
section('Search "cpu"', function () use ($client) {
    $results = $client->search()->query('cpu');
    echo "  Result keys: " . implode(', ', array_keys($results)) . "\n";
    $nodes = $results['nodes'] ?? [];
    if (is_array($nodes)) {
        echo "  Nodes matched: " . count($nodes) . "\n";
    }
});

// 7. Info
section('Info', function () use ($client) {
    $info = $client->info()->get();
    echo "  Version: {$info->version}\n";
    echo "  Hostname: {$info->hostname}\n";
    echo "  OS: {$info->os}, Arch: {$info->architecture}\n";
    echo "  CPUs: {$info->cpus}\n";
    assert(!empty($info->hostname), 'Expected non-empty hostname');
});

echo "=== Results: {$passed} passed, {$failed} failed ===\n";
exit($failed > 0 ? 1 : 0);
