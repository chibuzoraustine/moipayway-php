<?php

declare(strict_types=1);

namespace Moipayway\Errors;

/**
 * NotFoundError — thrown for 404 responses.
 */
class NotFoundError extends MoipaywayError
{
    public function __construct(
        string $message,
        mixed $rawResponse = null,
        ?string $requestId = null,
    ) {
        parent::__construct($message, 404, $rawResponse, 'error', false, $requestId);
    }
}
