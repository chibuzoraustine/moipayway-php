<?php

declare(strict_types=1);

namespace Moipayway\Errors;

/**
 * NetworkError — thrown for connection, DNS, TLS, and timeout failures.
 */
class NetworkError extends MoipaywayError
{
    /** Whether this was a timeout error */
    public readonly bool $isTimeout;

    public function __construct(
        string $message,
        bool $isTimeout = false,
    ) {
        parent::__construct($message, 0, null, 'error', true);
        $this->isTimeout = $isTimeout;
    }
}
