<?php

declare(strict_types=1);

namespace Moipayway\Services\Verification;

use Moipayway\Services\BaseService;

/**
 * VerificationBiometricService — 2 endpoints
 *   POST verification/biometric/liveness/initiate
 *   POST verification/biometric/liveness/complete
 */
class BiometricService extends BaseService
{
    private const BASE = 'verification/biometric/liveness';

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function livenessInitiate(array $params): array
    {
        return $this->post(self::BASE . '/initiate', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function livenessComplete(array $params): array
    {
        return $this->post(self::BASE . '/complete', $params);
    }
}
