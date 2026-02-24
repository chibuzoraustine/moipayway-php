<?php

declare(strict_types=1);

namespace Moipayway\Services\Transfer;

use Moipayway\Services\BaseService;

/**
 * DirectTransferService — 8 endpoints
 *   POST wallet/transfer/direct/{initiate, calculator, status,
 *   supported-currencies, supported-route-types, supported-countries,
 *   supported-transfer-recipient-categories, details}
 */
class DirectService extends BaseService
{
    private const BASE = 'wallet/transfer/direct';

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function initiate(array $params): array
    {
        return $this->post(self::BASE . '/initiate', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function calculator(array $params): array
    {
        return $this->post(self::BASE . '/calculator', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function status(array $params): array
    {
        return $this->post(self::BASE . '/status', $params);
    }

    /** @param array<string, mixed>|null $params @return array<string, mixed> */
    public function supportedCurrencies(?array $params = null): array
    {
        return $this->post(self::BASE . '/supported-currencies', $params);
    }

    /** @param array<string, mixed>|null $params @return array<string, mixed> */
    public function supportedRouteTypes(?array $params = null): array
    {
        return $this->post(self::BASE . '/supported-route-types', $params);
    }

    /** @param array<string, mixed>|null $params @return array<string, mixed> */
    public function supportedCountries(?array $params = null): array
    {
        return $this->post(self::BASE . '/supported-countries', $params);
    }

    /** @param array<string, mixed>|null $params @return array<string, mixed> */
    public function supportedTransferRecipientCategories(?array $params = null): array
    {
        return $this->post(self::BASE . '/supported-transfer-recipient-categories', $params);
    }

    /** @param array<string, mixed>|null $params @return array<string, mixed> */
    public function details(?array $params = null): array
    {
        return $this->post(self::BASE . '/details', $params);
    }
}
