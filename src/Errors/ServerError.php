<?php

declare(strict_types=1);

namespace Moipayway\Errors;

/**
 * ServerError — thrown for 500, 502, 503, 504 responses.
 */
class ServerError extends MoipaywayError
{
    public function __construct(
        string $message,
        int $statusCode = 500,
        mixed $rawResponse = null,
        ?string $requestId = null,
    ) {
        parent::__construct($message, $statusCode, $rawResponse, 'error', true, $requestId);
    }
}
