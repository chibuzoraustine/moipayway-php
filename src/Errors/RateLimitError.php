<?php

declare(strict_types=1);

namespace Moipayway\Errors;

/**
 * RateLimitError — thrown for 429 responses.
 */
class RateLimitError extends MoipaywayError
{
    /** Seconds to wait before retrying */
    public readonly int $retryAfter;

    public function __construct(
        string $message,
        mixed $rawResponse = null,
        int $retryAfter = 0,
        ?string $requestId = null,
    ) {
        parent::__construct($message, 429, $rawResponse, 'error', true, $requestId);
        $this->retryAfter = $retryAfter;
    }
}
