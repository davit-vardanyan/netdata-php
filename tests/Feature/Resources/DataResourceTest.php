<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Feature\Resources;

use DavitVardanyan\Netdata\DTOs\MetricData;
use DavitVardanyan\Netdata\Requests\DataQueryRequest;
use DavitVardanyan\Netdata\Testing\NetdataFake;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class DataResourceTest extends TestCase
{
    /**
     * @return array<string, mixed>
     */
    private function getCpuFixture(): array
    {
        $content = file_get_contents(__DIR__ . '/../../Fixtures/data_cpu.json');
        assert($content !== false);

        /** @var array<string, mixed> */
        return json_decode($content, true, 512, JSON_THROW_ON_ERROR);
    }

    #[Test]
    public function it_queries_data(): void
    {
        $fixture = $this->getCpuFixture();

        $fake = NetdataFake::create()
            ->fakeData($fixture);

        $client = $fake->toClient();

        $request = DataQueryRequest::make()
            ->contexts('system.cpu')
            ->after(-600)
            ->before(0);

        $data = $client->data()->query($request);

        $this->assertInstanceOf(MetricData::class, $data);
        $this->assertFalse($data->isEmpty());
        $this->assertSame(['user', 'system', 'iowait', 'idle'], $data->labels);

        $fake->assertCalled('/api/v3/data');
    }

    #[Test]
    public function it_fetches_cpu_shortcut(): void
    {
        $fixture = $this->getCpuFixture();

        $fake = NetdataFake::create()
            ->fakeData($fixture);

        $client = $fake->toClient();
        $data = $client->data()->cpu();

        $this->assertInstanceOf(MetricData::class, $data);
        $this->assertSame(5, $data->points);
    }

    #[Test]
    public function it_fetches_memory_shortcut(): void
    {
        $content = file_get_contents(__DIR__ . '/../../Fixtures/data_memory.json');
        assert($content !== false);

        /** @var array<string, mixed> $fixture */
        $fixture = json_decode($content, true, 512, JSON_THROW_ON_ERROR);

        $fake = NetdataFake::create()
            ->fakeData($fixture);

        $client = $fake->toClient();
        $data = $client->data()->memory();

        $this->assertInstanceOf(MetricData::class, $data);
    }

    #[Test]
    public function it_fetches_disk_shortcut(): void
    {
        $fake = NetdataFake::create()
            ->fakeData([
                'result' => [
                    'labels' => ['time', 'used', 'free'],
                    'data' => [[1709550000000, [80.0, 0, 0], [20.0, 0, 0]]],
                    'points' => 1,
                    'after' => 1709550000000,
                    'before' => 1709550000000,
                ],
            ]);

        $client = $fake->toClient();
        $data = $client->data()->disk();

        $this->assertInstanceOf(MetricData::class, $data);
    }

    #[Test]
    public function it_fetches_network_shortcut(): void
    {
        $fake = NetdataFake::create()
            ->fakeData([
                'result' => [
                    'labels' => ['time', 'received', 'sent'],
                    'data' => [[1709550000000, [1024.0, 0, 0], [512.0, 0, 0]]],
                    'points' => 1,
                    'after' => 1709550000000,
                    'before' => 1709550000000,
                ],
            ]);

        $client = $fake->toClient();
        $data = $client->data()->network();

        $this->assertInstanceOf(MetricData::class, $data);
    }
}
