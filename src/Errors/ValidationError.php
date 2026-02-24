<?php

declare(strict_types=1);

namespace Moipayway\Errors;

/**
 * ValidationError — thrown for 400/422 responses with field-level errors.
 */
class ValidationError extends MoipaywayError
{
    /** @var array<string, string[]> Per-field validation errors */
    public readonly array $fields;

    /**
     * @param array<string, string[]> $fields
     */
    public function __construct(
        string $message,
        mixed $rawResponse = null,
        array $fields = [],
        ?string $requestId = null,
    ) {
        parent::__construct($message, 400, $rawResponse, 'failed', false, $requestId);
        $this->fields = $fields;
    }
}
