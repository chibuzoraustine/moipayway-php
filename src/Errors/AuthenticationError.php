<?php

declare(strict_types=1);

namespace Moipayway\Errors;

/**
 * AuthenticationError — thrown for 401/403 responses.
 */
class AuthenticationError extends MoipaywayError
{
    public function __construct(
        string $message,
        mixed $rawResponse = null,
        ?string $requestId = null,
    ) {
        parent::__construct($message, 401, $rawResponse, 'error', false, $requestId);
    }
}
