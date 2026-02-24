<?php

declare(strict_types=1);

namespace Moipayway\Errors;

/**
 * Base error class for all MoiPayWay SDK errors.
 */
class MoipaywayError extends \Exception
{
    /** API status string: "failed" or "error" */
    public readonly string $status;

    /** HTTP-equivalent response code */
    public readonly int $responseCode;

    /** Full raw API response body */
    public readonly mixed $rawResponse;

    /** Whether this error is retryable */
    public readonly bool $isRetryable;

    /** Request tracking ID if available */
    public readonly ?string $requestId;

    public function __construct(
        string $message,
        int $responseCode,
        mixed $rawResponse = null,
        string $status = 'error',
        bool $isRetryable = false,
        ?string $requestId = null,
    ) {
        parent::__construct($message, $responseCode);
        $this->status = $status;
        $this->responseCode = $responseCode;
        $this->rawResponse = $rawResponse;
        $this->isRetryable = $isRetryable;
        $this->requestId = $requestId;
    }
}
