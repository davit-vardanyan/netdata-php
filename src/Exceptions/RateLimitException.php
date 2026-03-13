<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Exceptions;

final class RateLimitException extends NetdataException
{
    /**
     * @param string $message
     * @param int $code
     * @param \Throwable|null $previous
     * @param array<string, mixed>|null $responseBody
     * @param int|null $retryAfter Seconds until retry is allowed
     */
    public function __construct(
        string $message,
        int $code = 0,
        ?\Throwable $previous = null,
        ?array $responseBody = null,
        public readonly ?int $retryAfter = null,
    ) {
        parent::__construct($message, $code, $previous, $responseBody);
    }
}
