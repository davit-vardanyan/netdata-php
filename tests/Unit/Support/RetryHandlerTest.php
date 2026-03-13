<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Tests\Unit\Support;

use DavitVardanyan\Netdata\Exceptions\ApiException;
use DavitVardanyan\Netdata\Exceptions\AuthenticationException;
use DavitVardanyan\Netdata\Exceptions\RateLimitException;
use DavitVardanyan\Netdata\Support\RetryHandler;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class RetryHandlerTest extends TestCase
{
    #[Test]
    public function it_executes_callback_on_success(): void
    {
        $handler = new RetryHandler(maxRetries: 3, baseDelayMs: 10);
        $result = $handler->execute(fn (): string => 'success');

        $this->assertSame('success', $result);
    }

    #[Test]
    public function it_retries_on_5xx_errors(): void
    {
        $attempts = 0;
        $handler = new RetryHandler(maxRetries: 3, baseDelayMs: 1);

        $result = $handler->execute(function () use (&$attempts): string {
            $attempts++;
            if ($attempts < 3) {
                throw new ApiException('Server error', 500);
            }

            return 'success after retries';
        });

        $this->assertSame('success after retries', $result);
        $this->assertSame(3, $attempts);
    }

    #[Test]
    public function it_retries_on_429_errors(): void
    {
        $attempts = 0;
        $handler = new RetryHandler(maxRetries: 3, baseDelayMs: 1);

        $result = $handler->execute(function () use (&$attempts): string {
            $attempts++;
            if ($attempts < 2) {
                throw new RateLimitException('Rate limited', 429, retryAfter: 1);
            }

            return 'success';
        });

        $this->assertSame('success', $result);
        $this->assertSame(2, $attempts);
    }

    #[Test]
    public function it_does_not_retry_on_4xx_errors(): void
    {
        $handler = new RetryHandler(maxRetries: 3, baseDelayMs: 1);

        $this->expectException(AuthenticationException::class);

        $handler->execute(function (): never {
            throw new AuthenticationException('Unauthorized', 401);
        });
    }

    #[Test]
    public function it_throws_after_max_retries(): void
    {
        $handler = new RetryHandler(maxRetries: 2, baseDelayMs: 1);

        $this->expectException(ApiException::class);

        $handler->execute(function (): never {
            throw new ApiException('Server error', 500);
        });
    }

    #[Test]
    public function it_identifies_retryable_errors(): void
    {
        $handler = new RetryHandler();

        $this->assertTrue($handler->isRetryable(new ApiException('', 429)));
        $this->assertTrue($handler->isRetryable(new ApiException('', 500)));
        $this->assertTrue($handler->isRetryable(new ApiException('', 502)));
        $this->assertTrue($handler->isRetryable(new ApiException('', 503)));
        $this->assertFalse($handler->isRetryable(new ApiException('', 400)));
        $this->assertFalse($handler->isRetryable(new ApiException('', 401)));
        $this->assertFalse($handler->isRetryable(new ApiException('', 404)));
        $this->assertFalse($handler->isRetryable(new ApiException('', 422)));
    }

    #[Test]
    public function it_calculates_exponential_backoff(): void
    {
        $handler = new RetryHandler(baseDelayMs: 1000);
        $exception = new ApiException('Server error', 500);

        // Attempt 0: base * 2^0 = 1000 + jitter(0-500)
        $delay0 = $handler->calculateDelay(0, $exception);
        $this->assertGreaterThanOrEqual(1000, $delay0);
        $this->assertLessThanOrEqual(1500, $delay0);

        // Attempt 1: base * 2^1 = 2000 + jitter(0-1000)
        $delay1 = $handler->calculateDelay(1, $exception);
        $this->assertGreaterThanOrEqual(2000, $delay1);
        $this->assertLessThanOrEqual(3000, $delay1);
    }

    #[Test]
    public function it_respects_retry_after_header(): void
    {
        $handler = new RetryHandler(baseDelayMs: 100);
        $exception = new RateLimitException('Rate limited', 429, retryAfter: 5);

        $delay = $handler->calculateDelay(0, $exception);
        $this->assertSame(5000, $delay);
    }
}
