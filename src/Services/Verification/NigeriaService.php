<?php

declare(strict_types=1);

namespace Moipayway\Services\Verification;

use Moipayway\Services\BaseService;

/**
 * VerificationNigeriaService — 18 endpoints
 *   POST verification/ng/bvn/initiate, bvn/complete, bvn-advance,
 *   nin, vnin, drivers-license, voters-card, international-passport,
 *   phone-number, phone-number-advance, cac, tin,
 *   bank-account/initiate, bank-account/complete,
 *   credit-bureau, stamp-duty, address/initiate, address/details
 */
class NigeriaService extends BaseService
{
    private const BASE = 'verification/ng';

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function bvnInitiate(array $params): array
    {
        return $this->post(self::BASE . '/bvn/initiate', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function bvnComplete(array $params): array
    {
        return $this->post(self::BASE . '/bvn/complete', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function bvnAdvance(array $params): array
    {
        return $this->post(self::BASE . '/bvn-advance', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function nin(array $params): array
    {
        return $this->post(self::BASE . '/nin', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function vnin(array $params): array
    {
        return $this->post(self::BASE . '/vnin', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function driversLicense(array $params): array
    {
        return $this->post(self::BASE . '/drivers-license', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function votersCard(array $params): array
    {
        return $this->post(self::BASE . '/voters-card', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function internationalPassport(array $params): array
    {
        return $this->post(self::BASE . '/international-passport', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function phoneNumber(array $params): array
    {
        return $this->post(self::BASE . '/phone-number', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function phoneNumberAdvance(array $params): array
    {
        return $this->post(self::BASE . '/phone-number-advance', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function cac(array $params): array
    {
        return $this->post(self::BASE . '/cac', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function tin(array $params): array
    {
        return $this->post(self::BASE . '/tin', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function bankAccountInitiate(array $params): array
    {
        return $this->post(self::BASE . '/bank-account/initiate', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function bankAccountComplete(array $params): array
    {
        return $this->post(self::BASE . '/bank-account/complete', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function creditBureau(array $params): array
    {
        return $this->post(self::BASE . '/credit-bureau', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function stampDuty(array $params): array
    {
        return $this->post(self::BASE . '/stamp-duty', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function addressInitiate(array $params): array
    {
        return $this->post(self::BASE . '/address/initiate', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function addressDetails(array $params): array
    {
        return $this->post(self::BASE . '/address/details', $params);
    }
}
