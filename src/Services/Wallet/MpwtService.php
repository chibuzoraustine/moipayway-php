<?php

declare(strict_types=1);

namespace Moipayway\Services\Wallet;

use Moipayway\Services\BaseService;

/**
 * MpwtService — 3 endpoints
 *   POST wallet/mpwt/balance
 *   POST wallet/mpwt/fees
 *   POST wallet/mpwt/fund
 */
class MpwtService extends BaseService
{
    private const BASE = 'wallet/mpwt';

    /** @param array<string, mixed>|null $params @return array<string, mixed> */
    public function balance(?array $params = null): array
    {
        return $this->post(self::BASE . '/balance', $params);
    }

    /** @param array<string, mixed>|null $params @return array<string, mixed> */
    public function fees(?array $params = null): array
    {
        return $this->post(self::BASE . '/fees', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function fund(array $params): array
    {
        return $this->post(self::BASE . '/fund', $params);
    }
}
