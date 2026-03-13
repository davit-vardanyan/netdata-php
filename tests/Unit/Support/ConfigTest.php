<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Unit\Support;

use DavitVardanyan\Netdata\Exceptions\ValidationException;
use DavitVardanyan\Netdata\Support\Config;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ConfigTest extends TestCase
{
    #[Test]
    public function it_creates_config_with_defaults(): void
    {
        $config = new Config(token: 'test-token');

        $this->assertSame('test-token', $config->token);
        $this->assertSame('https://app.netdata.cloud', $config->baseUrl);
        $this->assertSame(30, $config->connectTimeout);
        $this->assertSame(60, $config->readTimeout);
        $this->assertSame(3, $config->maxRetries);
        $this->assertSame(1000, $config->retryBaseDelayMs);
    }

    #[Test]
    public function it_creates_config_with_custom_values(): void
    {
        $config = new Config(
            token: 'custom-token',
            baseUrl: 'https://custom.netdata.cloud',
            connectTimeout: 10,
            readTimeout: 30,
            maxRetries: 5,
            retryBaseDelayMs: 2000,
        );

        $this->assertSame('custom-token', $config->token);
        $this->assertSame('https://custom.netdata.cloud', $config->baseUrl);
        $this->assertSame(10, $config->connectTimeout);
        $this->assertSame(30, $config->readTimeout);
        $this->assertSame(5, $config->maxRetries);
        $this->assertSame(2000, $config->retryBaseDelayMs);
    }

    #[Test]
    public function it_throws_on_empty_token(): void
    {
        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('API token is required.');

        new Config(token: '');
    }
}
