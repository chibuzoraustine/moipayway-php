<?php

declare(strict_types=1);

namespace Moipayway\Errors;

/**
 * Factory: creates the appropriate typed error from an HTTP status code and response body.
 */
final class ErrorFactory
{
    /**
     * @param array<string, mixed> $body
     */
    public static function createApiError(int $statusCode, array $body, ?string $requestId = null): MoipaywayError
    {
        $message = $body['message'] ?? "Request failed with status {$statusCode}";

        return match ($statusCode) {
            400, 422 => new ValidationError(
                $message,
                $body,
                self::extractFields($body),
                $requestId,
            ),
            401, 403 => new AuthenticationError($message, $body, $requestId),
            404 => new NotFoundError($message, $body, $requestId),
            409 => new ConflictError($message, $body, $requestId),
            429 => new RateLimitError($message, $body, 0, $requestId),
            500, 502, 503, 504 => new ServerError($message, $statusCode, $body, $requestId),
            default => new MoipaywayError(
                $message,
                $statusCode,
                $body,
                $body['status'] ?? 'error',
                false,
                $requestId,
            ),
        };
    }

    /**
     * Extract per-field validation errors from the response body.
     *
     * @param array<string, mixed> $body
     * @return array<string, string[]>
     */
    private static function extractFields(array $body): array
    {
        $data = $body['data'] ?? null;
        if (is_array($data)) {
            /** @var array<string, string[]> $data */
            return $data;
        }
        return [];
    }
}
