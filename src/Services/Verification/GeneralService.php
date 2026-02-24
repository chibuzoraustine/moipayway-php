<?php

declare(strict_types=1);

namespace Moipayway\Services\Verification;

use Moipayway\Services\BaseService;

/**
 * VerificationGeneralService — 10 endpoints
 *   POST verification/sanction, pep, document/initiate, document/complete,
 *   general/institutions, details, status, document/selfie,
 *   biometric/liveness/initiate, biometric/liveness/complete
 */
class GeneralService extends BaseService
{
    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function sanction(array $params): array
    {
        return $this->post('verification/sanction', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function pep(array $params): array
    {
        return $this->post('verification/pep', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function documentInitiate(array $params): array
    {
        return $this->post('verification/document/initiate', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function documentComplete(array $params): array
    {
        return $this->post('verification/document/complete', $params);
    }

    /** @param array<string, mixed>|null $params @return array<string, mixed> */
    public function institutions(?array $params = null): array
    {
        return $this->post('verification/general/institutions', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function details(array $params): array
    {
        return $this->post('verification/details', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function status(array $params): array
    {
        return $this->post('verification/status', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function selfie(array $params): array
    {
        return $this->post('verification/document/selfie', $params);
    }
}
