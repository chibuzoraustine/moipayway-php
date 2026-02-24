<?php

declare(strict_types=1);

namespace Moipayway\Services;

/**
 * AuthenticationService — 3 endpoints
 *   POST authentication/initiate
 *   POST authentication/connect
 *   POST authentication/sign-out
 */
class AuthenticationService extends BaseService
{
    /**
     * Initiate authentication — sends OTP to registered email.
     * No auth required.
     *
     * @param array{email: string, type: string} $params
     * @return array<string, mixed>
     */
    public function initiate(array $params): array
    {
        return $this->post('authentication/initiate', $params);
    }

    /**
     * Connect — exchange OTP code for a bearer token.
     * After success, the token is automatically stored in the HTTP client.
     *
     * @param array{email: string, code: string} $params
     * @return array<string, mixed>
     */
    public function connect(array $params): array
    {
        $response = $this->post('authentication/connect', $params);
        // Auto-store the token per auth-spec requirement
        if (isset($response['data']['token'])) {
            $this->http->setToken($response['data']['token']);
        }
        return $response;
    }

    /**
     * Sign out — invalidates the current bearer token.
     * Clears the local token state after successful API call.
     *
     * @return array<string, mixed>
     */
    public function signOut(): array
    {
        $response = $this->post('authentication/sign-out');
        // Clear local token state per auth-spec requirement
        $this->http->setToken(null);
        return $response;
    }
}
