<?php

declare(strict_types=1);

namespace Moipayway\Services\Transfer;

use Moipayway\Services\BaseService;

/**
 * CrossTransferService — 4 endpoints
 *   POST wallet/transfer/cross/{initiate, calculator, status, details}
 */
class CrossService extends BaseService
{
    private const BASE = 'wallet/transfer/cross';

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
    public function details(?array $params = null): array
    {
        return $this->post(self::BASE . '/details', $params);
    }
}
