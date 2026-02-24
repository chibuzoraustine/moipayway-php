<?php

declare(strict_types=1);

namespace Moipayway\Services\Exchange;

use Moipayway\Services\BaseService;

/**
 * FiatToCryptoExchangeService — 3 endpoints
 *   POST wallet/exchange/fiat_to_crypto/{initiate, calculator, details}
 */
class FiatToCryptoService extends BaseService
{
    private const BASE = 'wallet/exchange/fiat_to_crypto';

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
