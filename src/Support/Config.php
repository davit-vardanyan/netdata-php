<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Support;

use DavitVardanyan\Netdata\Exceptions\ValidationException;

final readonly class Config
{
    /**
     * @param string $token API bearer token
     * @param string $baseUrl Netdata Cloud base URL
     * @param int $connectTimeout Connection timeout in seconds
     * @param int $readTimeout Read timeout in seconds
     * @param int $maxRetries Maximum number of retry attempts
     * @param int $retryBaseDelayMs Base delay between retries in milliseconds
     *
     * @throws ValidationException If token is empty
     */
    public function __construct(
        public string $token,
        public string $baseUrl = 'https://app.netdata.cloud',
        public int $connectTimeout = 30,
        public int $readTimeout = 60,
        public int $maxRetries = 3,
        public int $retryBaseDelayMs = 1000,
    ) {
        if (empty($this->token)) {
            throw new ValidationException('API token is required.');
        }
    }
}
