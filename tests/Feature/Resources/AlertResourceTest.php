<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Feature\Resources;

use DavitVardanyan\Netdata\DTOs\Alert;
use DavitVardanyan\Netdata\Enums\AlertStatus;
use DavitVardanyan\Netdata\Testing\NetdataFake;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class AlertResourceTest extends TestCase
{
    #[Test]
    public function it_lists_alerts(): void
    {
        $fixture = $this->loadFixture('alerts_v3.json');

        $fake = NetdataFake::create()
            ->fakeAlerts($fixture);

        $client = $fake->toClient();
        $alerts = $client->alerts()->list();

        $this->assertCount(2, $alerts);
        $this->assertInstanceOf(Alert::class, $alerts->first());
        $this->assertSame('cpu_high_usage', $alerts->first()->name);
        $this->assertSame(AlertStatus::Warning, $alerts->first()->status);

        $fake->assertCalled('/api/v3/alerts');
    }

    #[Test]
    public function it_gets_alert_transitions(): void
    {
        $fake = NetdataFake::create()
            ->fakeResponse('/api/v3/alert_transitions', [
                'transitions' => [['id' => 't-1', 'status' => 'warning']],
            ]);

        $client = $fake->toClient();
        $result = $client->alerts()->transitions();

        $this->assertIsArray($result);
        $fake->assertCalled('/api/v3/alert_transitions');
    }

    #[Test]
    public function it_gets_alert_config(): void
    {
        $fake = NetdataFake::create()
            ->fakeResponse('/api/v3/alert_config', [
                'configs' => [['name' => 'cpu_high']],
            ]);

        $client = $fake->toClient();
        $result = $client->alerts()->config();

        $this->assertIsArray($result);
        $fake->assertCalled('/api/v3/alert_config');
    }

    #[Test]
    public function it_handles_empty_alerts(): void
    {
        $fake = NetdataFake::create()
            ->fakeAlerts([]);

        $client = $fake->toClient();
        $alerts = $client->alerts()->list();

        $this->assertTrue($alerts->isEmpty());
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
