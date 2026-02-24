<?php

declare(strict_types=1);

namespace Moipayway\Utils;

/**
 * Webhook signature verification utility.
 * Uses HMAC-SHA512 with timing-safe comparison per auth-spec.md.
 */
final class Webhook
{
    /**
     * Verify a webhook signature against a secret.
     *
     * @param string $payload   The raw request body string
     * @param string $signature The value of the `X-Webhook-Signature` header
     * @param string $secret    Your webhook secret from MoiPayWay dashboard
     * @return bool True if the signature is valid
     *
     * @example
     * ```php
     * $isValid = \Moipayway\Moipayway::webhooks()->verifySignature(
     *     $rawBody,
     *     $_SERVER['HTTP_X_WEBHOOK_SIGNATURE'],
     *     'your_webhook_secret'
     * );
     * ```
     */
    public static function verifySignature(string $payload, string $signature, string $secret): bool
    {
        if ($payload === '' || $signature === '' || $secret === '') {
            return false;
        }

        $expectedSignature = hash_hmac('sha512', $payload, $secret);

        return hash_equals($expectedSignature, $signature);
    }

    /**
     * Parse a webhook request body into an associative array.
     *
     * @param string|array<string, mixed> $body The raw request body (string or already-decoded array)
     * @return array<string, mixed> Parsed webhook event data
     * @throws \JsonException If the body string is invalid JSON
     */
    public static function parseEvent(string|array $body): array
    {
        if (is_string($body)) {
            /** @var array<string, mixed> */
            return json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        }
        return $body;
    }
}
