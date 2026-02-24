<?php

declare(strict_types=1);

namespace Moipayway\Errors;

/**
 * ConflictError — thrown for 409 responses (e.g. duplicate idempotency key).
 */
class ConflictError extends MoipaywayError
{
    public function __construct(
        string $message,
        mixed $rawResponse = null,
        ?string $requestId = null,
    ) {
        parent::__construct($message, 409, $rawResponse, 'failed', false, $requestId);
    }
}
