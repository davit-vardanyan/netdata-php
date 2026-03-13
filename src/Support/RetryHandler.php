<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Support;

use Psr\Log\LoggerInterface;

final class RetryHandler
{
    /**
     * @param int $maxRetries Maximum number of retry attempts
     * @param int $baseDelayMs Base delay between retries in milliseconds
     * @param LoggerInterface|null $logger Optional PSR-3 logger
     */
    public function __construct(
        private readonly int $maxRetries = 3,
        private readonly int $baseDelayMs = 1000,
        private readonly ?LoggerInterface $logger = null,
    ) {
    }

    /**
     * Execute a callable with retry logic.
     *
     * @template T
     *
     * @param callable(): T $callback
     *
     * @return T
     *
     * @throws \Throwable
     */
    public function execute(callable $callback): mixed
    {
        $attempt = 0;
        $lastException = null;

        while ($attempt <= $this->maxRetries) {
            try {
                return $callback();
            } catch (\Throwable $e) {
                $lastException = $e;

                if (!$this->isRetryable($e) || $attempt >= $this->maxRetries) {
                    throw $e;
                }

                $delay = $this->calculateDelay($attempt, $e);

                $this->logger?->warning('Retrying request', [
                    'attempt' => $attempt + 1,
                    'max_retries' => $this->maxRetries,
                    'delay_ms' => $delay,
                    'error' => $e->getMessage(),
                ]);

                $this->sleep($delay);
                $attempt++;
            }
        }

        // This should never be reached, but just in case
        throw $lastException ?? new \RuntimeException('Retry handler exhausted with no result.');
    }

    /**
     * @param \Throwable $e
     *
     * @return bool
     */
    public function isRetryable(\Throwable $e): bool
    {
        $code = $e->getCode();

        // Retry on 429 (rate limit) and 5xx (server errors)
        return $code === 429 || ($code >= 500 && $code < 600);
    }

    /**
     * @param int $attempt
     * @param \Throwable $e
     *
     * @return int Delay in milliseconds
     */
    public function calculateDelay(int $attempt, \Throwable $e): int
    {
        // Check for Retry-After header in the exception message context
        if ($e instanceof \DavitVardanyan\Netdata\Exceptions\RateLimitException && $e->retryAfter !== null) {
            return $e->retryAfter * 1000;
        }

        // Exponential backoff: baseDelay * 2^attempt
        $delay = $this->baseDelayMs * (2 ** $attempt);

        // Add jitter: random value between 0 and 50% of the delay
        $jitter = random_int(0, (int) ($delay * 0.5));

        return $delay + $jitter;
    }

    /**
     * @param int $milliseconds
     *
     * @return void
     */
    protected function sleep(int $milliseconds): void
    {
        usleep($milliseconds * 1000);
    }
}
