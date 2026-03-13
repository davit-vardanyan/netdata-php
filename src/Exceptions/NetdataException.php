<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Exceptions;

class NetdataException extends \RuntimeException
{
    /**
     * @param string $message
     * @param int $code
     * @param \Throwable|null $previous
     * @param array<string, mixed>|null $responseBody
     */
    public function __construct(
        string $message,
        int $code = 0,
        ?\Throwable $previous = null,
        public readonly ?array $responseBody = null,
    ) {
        parent::__construct($message, $code, $previous);
    }
}
