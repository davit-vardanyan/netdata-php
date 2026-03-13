<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Unit;

use DavitVardanyan\Netdata\NetdataClient;
use DavitVardanyan\Netdata\Resources\AlertResource;
use DavitVardanyan\Netdata\Resources\AllMetricsResource;
use DavitVardanyan\Netdata\Resources\BadgeResource;
use DavitVardanyan\Netdata\Resources\ClaimResource;
use DavitVardanyan\Netdata\Resources\ConfigResource;
use DavitVardanyan\Netdata\Resources\ContextResource;
use DavitVardanyan\Netdata\Resources\DataResource;
use DavitVardanyan\Netdata\Resources\FunctionResource;
use DavitVardanyan\Netdata\Resources\InfoResource;
use DavitVardanyan\Netdata\Resources\NodeResource;
use DavitVardanyan\Netdata\Resources\SearchResource;
use DavitVardanyan\Netdata\Resources\StreamPathResource;
use DavitVardanyan\Netdata\Resources\WeightsResource;
use DavitVardanyan\Netdata\Support\Config;
use DavitVardanyan\Netdata\Testing\NetdataFake;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class NetdataClientTest extends TestCase
{
    #[Test]
    public function it_creates_with_config(): void
    {
        $fake = NetdataFake::create();
        $client = new NetdataClient(
            config: new Config(token: 'test-token'),
            httpClient: $fake,
        );

        $this->assertInstanceOf(NetdataClient::class, $client);
    }

    #[Test]
    public function it_creates_with_make_factory(): void
    {
        $client = NetdataClient::make('test-token');

        $this->assertInstanceOf(NetdataClient::class, $client);
    }

    #[Test]
    public function it_returns_data_resource(): void
    {
        $client = NetdataFake::create()->toClient();

        $this->assertInstanceOf(DataResource::class, $client->data());
    }

    #[Test]
    public function it_returns_weights_resource(): void
    {
        $client = NetdataFake::create()->toClient();

        $this->assertInstanceOf(WeightsResource::class, $client->weights());
    }

    #[Test]
    public function it_returns_context_resource(): void
    {
        $client = NetdataFake::create()->toClient();

        $this->assertInstanceOf(ContextResource::class, $client->contexts());
    }

    #[Test]
    public function it_returns_node_resource(): void
    {
        $client = NetdataFake::create()->toClient();

        $this->assertInstanceOf(NodeResource::class, $client->nodes());
    }

    #[Test]
    public function it_returns_alert_resource(): void
    {
        $client = NetdataFake::create()->toClient();

        $this->assertInstanceOf(AlertResource::class, $client->alerts());
    }

    #[Test]
    public function it_returns_function_resource(): void
    {
        $client = NetdataFake::create()->toClient();

        $this->assertInstanceOf(FunctionResource::class, $client->functions());
    }

    #[Test]
    public function it_returns_info_resource(): void
    {
        $client = NetdataFake::create()->toClient();

        $this->assertInstanceOf(InfoResource::class, $client->info());
    }

    #[Test]
    public function it_returns_search_resource(): void
    {
        $client = NetdataFake::create()->toClient();

        $this->assertInstanceOf(SearchResource::class, $client->search());
    }

    #[Test]
    public function it_returns_badges_resource(): void
    {
        $client = NetdataFake::create()->toClient();

        $this->assertInstanceOf(BadgeResource::class, $client->badges());
    }

    #[Test]
    public function it_returns_all_metrics_resource(): void
    {
        $client = NetdataFake::create()->toClient();

        $this->assertInstanceOf(AllMetricsResource::class, $client->allMetrics());
    }

    #[Test]
    public function it_returns_config_resource(): void
    {
        $client = NetdataFake::create()->toClient();

        $this->assertInstanceOf(ConfigResource::class, $client->config());
    }

    #[Test]
    public function it_returns_stream_path_resource(): void
    {
        $client = NetdataFake::create()->toClient();

        $this->assertInstanceOf(StreamPathResource::class, $client->streamPath());
    }

    #[Test]
    public function it_returns_claim_resource(): void
    {
        $client = NetdataFake::create()->toClient();

        $this->assertInstanceOf(ClaimResource::class, $client->claim());
    }

    #[Test]
    public function it_lazily_instantiates_resources(): void
    {
        $client = NetdataFake::create()->toClient();

        $data1 = $client->data();
        $data2 = $client->data();

        $this->assertSame($data1, $data2);
    }
}
