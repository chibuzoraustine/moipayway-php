<?php

declare(strict_types=1);

namespace Moipayway\Services\Exchange;

use Moipayway\Services\BaseService;

/**
 * CryptoToFiatExchangeService — 3 endpoints
 *   POST wallet/exchange/crypto_to_fiat/{initiate, calculator, details}
 */
class CryptoToFiatService extends BaseService
{
    private const BASE = 'wallet/exchange/crypto_to_fiat';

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

    /** @param array<string, mixed>|null $params @return array<string, mixed> */
    public function details(?array $params = null): array
    {
        return $this->post(self::BASE . '/details', $params);
    }
}
