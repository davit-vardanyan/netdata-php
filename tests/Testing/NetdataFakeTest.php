<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Testing;

use DavitVardanyan\Netdata\NetdataClient;
use DavitVardanyan\Netdata\Testing\NetdataFake;
use PHPUnit\Framework\AssertionFailedError;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class NetdataFakeTest extends TestCase
{
    #[Test]
    public function it_creates_instance(): void
    {
        $fake = NetdataFake::create();
        $this->assertInstanceOf(NetdataFake::class, $fake);
    }

    #[Test]
    public function it_creates_client(): void
    {
        $fake = NetdataFake::create();
        $client = $fake->toClient();

        $this->assertInstanceOf(NetdataClient::class, $client);
    }

    #[Test]
    public function it_fakes_get_responses(): void
    {
        $fake = NetdataFake::create()
            ->fakeResponse('/api/v3/info', [
                'version' => 'v2.9.0',
            ]);

        $response = $fake->get('https://app.netdata.cloud/api/v3/info');

        $this->assertSame(200, $response['status']);
        $this->assertSame('v2.9.0', $response['body']['version']);
    }

    #[Test]
    public function it_fakes_post_responses(): void
    {
        $fake = NetdataFake::create()
            ->fakeResponse('/api/v3/config', ['status' => 'ok']);

        $response = $fake->post('https://app.netdata.cloud/api/v3/config', ['key' => 'value']);

        $this->assertSame(200, $response['status']);
        $this->assertArrayHasKey('status', $response['body']);
    }

    #[Test]
    public function it_fakes_raw_responses(): void
    {
        $fake = NetdataFake::create()
            ->fakeRawResponse('/api/v3/badge.svg', '<svg>test</svg>');

        $result = $fake->getRaw('https://app.netdata.cloud/api/v3/badge.svg');

        $this->assertSame('<svg>test</svg>', $result);
    }

    #[Test]
    public function it_returns_empty_for_unregistered_uri(): void
    {
        $fake = NetdataFake::create();

        $response = $fake->get('https://app.netdata.cloud/api/unknown');

        $this->assertSame(200, $response['status']);
        $this->assertSame([], $response['body']);
    }

    #[Test]
    public function it_returns_empty_string_for_unregistered_raw_uri(): void
    {
        $fake = NetdataFake::create();

        $result = $fake->getRaw('https://app.netdata.cloud/api/unknown');

        $this->assertSame('', $result);
    }

    #[Test]
    public function it_asserts_uri_was_called(): void
    {
        $fake = NetdataFake::create();
        $fake->get('https://app.netdata.cloud/api/v3/info');

        $fake->assertCalled('/api/v3/info');
    }

    #[Test]
    public function it_fails_assert_called_when_not_called(): void
    {
        $fake = NetdataFake::create();

        $this->expectException(AssertionFailedError::class);
        $fake->assertCalled('/api/v3/info');
    }

    #[Test]
    public function it_asserts_call_count(): void
    {
        $fake = NetdataFake::create();
        $fake->get('https://app.netdata.cloud/api/v3/nodes');
        $fake->get('https://app.netdata.cloud/api/v3/nodes');

        $fake->assertCalledTimes('/api/v3/nodes', 2);
    }

    #[Test]
    public function it_fails_assert_call_count(): void
    {
        $fake = NetdataFake::create();
        $fake->get('https://app.netdata.cloud/api/v3/nodes');

        $this->expectException(AssertionFailedError::class);
        $fake->assertCalledTimes('/api/v3/nodes', 3);
    }

    #[Test]
    public function it_asserts_nothing_sent(): void
    {
        $fake = NetdataFake::create();

        $fake->assertNothingSent();
    }

    #[Test]
    public function it_fails_assert_nothing_sent_when_calls_exist(): void
    {
        $fake = NetdataFake::create();
        $fake->get('https://app.netdata.cloud/api/v3/info');

        $this->expectException(AssertionFailedError::class);
        $fake->assertNothingSent();
    }

    #[Test]
    public function it_fakes_nodes_convenience(): void
    {
        $fake = NetdataFake::create()
            ->fakeNodes([
                ['id' => 'node-1', 'name' => 'web-server', 'os' => 'linux'],
                ['id' => 'node-2', 'name' => 'db-server', 'os' => 'linux'],
            ]);

        $client = $fake->toClient();
        $nodes = $client->nodes()->list();

        $this->assertSame(2, $nodes->count());
        $fake->assertCalled('/api/v3/nodes');
    }

    #[Test]
    public function it_fakes_alerts_convenience(): void
    {
        $fake = NetdataFake::create()
            ->fakeAlerts([
                ['name' => 'cpu_high', 'chart' => 'system.cpu', 'status' => 'warning', 'value' => 85, 'units' => '%', 'info' => '', 'last_status_change' => 0],
            ]);

        $client = $fake->toClient();
        $alerts = $client->alerts()->list();

        $this->assertSame(1, $alerts->count());
        $fake->assertCalled('/api/v3/alerts');
    }

    #[Test]
    public function it_supports_fluent_chaining(): void
    {
        $fake = NetdataFake::create()
            ->fakeNodes([['id' => 'n-1', 'name' => 'Server', 'os' => 'linux']])
            ->fakeAlerts([])
            ->fakeInfo(['version' => 'v2.9.0', 'uid' => 'uid', 'hostname' => 'h', 'os' => 'linux', 'architecture' => 'x86_64', 'cpus' => 4, 'host_labels' => []]);

        $client = $fake->toClient();

        $this->assertSame(1, $client->nodes()->list()->count());
        $this->assertTrue($client->alerts()->list()->isEmpty());
    }

    #[Test]
    public function it_records_raw_calls(): void
    {
        $fake = NetdataFake::create()
            ->fakeRawResponse('/api/v3/allmetrics', 'metrics');

        $fake->getRaw('https://app.netdata.cloud/api/v3/allmetrics');

        $fake->assertCalled('/api/v3/allmetrics');
    }
}
