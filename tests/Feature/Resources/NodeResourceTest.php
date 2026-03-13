<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Feature\Resources;

use DavitVardanyan\Netdata\DTOs\Node;
use DavitVardanyan\Netdata\Testing\NetdataFake;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class NodeResourceTest extends TestCase
{
    #[Test]
    public function it_lists_nodes(): void
    {
        $fixture = $this->loadFixture('nodes_v3.json');

        $fake = NetdataFake::create()->fakeNodes($fixture);
        $client = $fake->toClient();

        $nodes = $client->nodes()->list();

        $this->assertCount(2, $nodes);
        $this->assertInstanceOf(Node::class, $nodes->first());
        $this->assertSame('node-001-abc', $nodes->first()->id);
        $this->assertSame('web-server-01', $nodes->first()->name);
        $this->assertSame('Ubuntu', $nodes->first()->osName);

        $fake->assertCalled('/api/v3/nodes');
    }

    #[Test]
    public function it_handles_empty_nodes_list(): void
    {
        $fake = NetdataFake::create()->fakeNodes([]);
        $client = $fake->toClient();

        $nodes = $client->nodes()->list();

        $this->assertTrue($nodes->isEmpty());
    }

    #[Test]
    public function it_lists_node_instances(): void
    {
        $fake = NetdataFake::create()
            ->fakeResponse('/api/v3/node_instances', [
                ['id' => 'inst-1', 'node_id' => 'node-1'],
            ]);

        $client = $fake->toClient();
        $result = $client->nodes()->instances();

        $this->assertIsArray($result);
        $fake->assertCalled('/api/v3/node_instances');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function loadFixture(string $filename): array
    {
        $content = file_get_contents(__DIR__ . '/../../Fixtures/' . $filename);
        assert($content !== false);

        /** @var array<int, array<string, mixed>> */
        return json_decode($content, true, 512, JSON_THROW_ON_ERROR);
    }
}
