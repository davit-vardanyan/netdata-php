<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Feature\Resources;

use DavitVardanyan\Netdata\DTOs\Context;
use DavitVardanyan\Netdata\Testing\NetdataFake;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ContextResourceTest extends TestCase
{
    #[Test]
    public function it_lists_contexts(): void
    {
        $fixture = $this->loadFixture('contexts_v3.json');

        $fake = NetdataFake::create()
            ->fakeContexts($fixture);

        $client = $fake->toClient();
        $contexts = $client->contexts()->list();

        $this->assertCount(3, $contexts);
        $this->assertInstanceOf(Context::class, $contexts->first());
        $this->assertSame('system.cpu', $contexts->first()->id);

        $fake->assertCalled('/api/v3/contexts');
    }

    #[Test]
    public function it_gets_single_context(): void
    {
        $fake = NetdataFake::create()
            ->fakeResponse('/api/v3/context', [
                'id' => 'system.cpu',
                'name' => 'system.cpu',
                'family' => 'cpu',
                'chart_type' => 'stacked',
                'units' => 'percentage',
                'priority' => 100,
                'first_entry' => 1709540000,
                'last_entry' => 1709550000,
            ]);

        $client = $fake->toClient();
        $context = $client->contexts()->get('system.cpu');

        $this->assertInstanceOf(Context::class, $context);
        $this->assertSame('system.cpu', $context->id);
        $fake->assertCalled('/api/v3/context');
    }

    #[Test]
    public function it_handles_empty_contexts(): void
    {
        $fake = NetdataFake::create()
            ->fakeContexts([]);

        $client = $fake->toClient();
        $contexts = $client->contexts()->list();

        $this->assertTrue($contexts->isEmpty());
    }

    /**
     * @return array<string, mixed>
     */
    private function loadFixture(string $filename): array
    {
        $content = file_get_contents(__DIR__ . '/../../Fixtures/' . $filename);
        assert($content !== false);

        /** @var array<string, mixed> */
        return json_decode($content, true, 512, JSON_THROW_ON_ERROR);
    }
}
