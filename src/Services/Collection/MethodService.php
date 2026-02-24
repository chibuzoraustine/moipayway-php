<?php

declare(strict_types=1);

namespace Moipayway\Services\Collection;

use Moipayway\Services\BaseService;

/**
 * CollectionMethodService — 13 endpoints
 *   POST wallet/collection/method/{create, authorize-otp, resend-otp, authorize-3ds,
 *   confirmation, link, charge, details, terminate,
 *   supported-institutions, supported-currencies, supported-countries, supported-networks}
 */
class MethodService extends BaseService
{
    private const BASE = 'wallet/collection/method';

    /** Create a payment method against an order. @param array<string, mixed> $params @return array<string, mixed> */
    public function create(array $params): array
    {
        return $this->post(self::BASE . '/create', $params);
    }

    /** Authorize card OTP. @param array<string, mixed> $params @return array<string, mixed> */
    public function authorizeOtp(array $params): array
    {
        return $this->post(self::BASE . '/authorize-otp', $params);
    }

    /** Resend card OTP. @param array<string, mixed> $params @return array<string, mixed> */
    public function resendOtp(array $params): array
    {
        return $this->post(self::BASE . '/resend-otp', $params);
    }

    /** Handle 3D Secure redirect. @param array<string, mixed> $params @return array<string, mixed> */
    public function authorize3ds(array $params): array
    {
        return $this->post(self::BASE . '/authorize-3ds', $params);
    }

    /** Confirm a payment method. @param array<string, mixed> $params @return array<string, mixed> */
    public function confirmation(array $params): array
    {
        return $this->post(self::BASE . '/confirmation', $params);
    }

    /** Link a card token for recurring payments. @param array<string, mixed> $params @return array<string, mixed> */
    public function link(array $params): array
    {
        return $this->post(self::BASE . '/link', $params);
    }

    /** Charge a direct debit mandate. @param array<string, mixed> $params @return array<string, mixed> */
    public function charge(array $params): array
    {
        return $this->post(self::BASE . '/charge', $params);
    }

    /** Get payment method details. @param array<string, mixed> $params @return array<string, mixed> */
    public function details(array $params): array
    {
        return $this->post(self::BASE . '/details', $params);
    }

    /** Terminate a payment method. @param array<string, mixed> $params @return array<string, mixed> */
    public function terminate(array $params): array
    {
        return $this->post(self::BASE . '/terminate', $params);
    }

    /** List supported institutions. @param array<string, mixed> $params @return array<string, mixed> */
    public function supportedInstitutions(array $params): array
    {
        return $this->post(self::BASE . '/supported-institutions', $params);
    }

    /** List supported currencies. @param array<string, mixed> $params @return array<string, mixed> */
    public function supportedCurrencies(array $params): array
    {
        return $this->post(self::BASE . '/supported-currencies', $params);
    }

    /** List supported countries. @param array<string, mixed> $params @return array<string, mixed> */
    public function supportedCountries(array $params): array
    {
        return $this->post(self::BASE . '/supported-countries', $params);
    }

    /** List supported networks for mobile money. @param array<string, mixed> $params @return array<string, mixed> */
    public function supportedNetworks(array $params): array
    {
        return $this->post(self::BASE . '/supported-networks', $params);
    }
}
