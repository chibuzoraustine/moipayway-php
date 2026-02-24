<?php

declare(strict_types=1);

namespace Moipayway\Utils;

/**
 * Card detail encryption utility.
 * Encrypts sensitive card data with the merchant's public key
 * for use with collection endpoints.
 */
final class Encryption
{
    /**
     * Encrypt card details for collection API calls.
     *
     * @param array{pan: string, expire_month: string, expire_year: string, cvv: string, pin?: string} $cardDetails
     * @param string $publicKey RSA public key (PEM format) from MoiPayWay dashboard
     * @return string Base64-encoded encrypted card details string
     *
     * @throws \RuntimeException If encryption fails
     *
     * @example
     * ```php
     * $encrypted = \Moipayway\Utils\Encryption::encryptCardDetails(
     *     [
     *         'pan' => '4111111111111111',
     *         'expire_month' => '12',
     *         'expire_year' => '2028',
     *         'cvv' => '123',
     *     ],
     *     $publicKeyPem
     * );
     * ```
     */
    public static function encryptCardDetails(array $cardDetails, string $publicKey): string
    {
        $plaintext = json_encode($cardDetails, JSON_THROW_ON_ERROR);

        $encrypted = '';
        $success = openssl_public_encrypt(
            $plaintext,
            $encrypted,
            $publicKey,
            OPENSSL_PKCS1_OAEP_PADDING,
        );

        if (!$success) {
            throw new \RuntimeException(
                'Failed to encrypt card details: ' . (openssl_error_string() ?: 'unknown error')
            );
        }

        return base64_encode($encrypted);
    }
}
