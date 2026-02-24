<?php

declare(strict_types=1);

namespace Moipayway\Services\Collection;

use Moipayway\Services\BaseService;

/**
 * CollectionManagerService — 5 endpoints
 *   POST wallet/collection/initiate
 *   POST wallet/collection/calculator
 *   POST wallet/collection/info
 *   POST wallet/collection/design-options
 *   POST wallet/collection/supported-methods
 */
class ManagerService extends BaseService
{
    private const BASE = 'wallet/collection';

    /**
     * Initiate a collection order.
     *
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function initiate(array $params): array
    {
        return $this->post(self::BASE . '/initiate', $params);
    }

    /**
     * Calculate collection fees.
     *
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function calculator(array $params): array
    {
        return $this->post(self::BASE . '/calculator', $params);
    }

    /**
     * Get collection order info.
     *
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function info(array $params): array
    {
        return $this->post(self::BASE . '/info', $params);
    }

    /**
     * Get payment page design options.
     *
     * @param array<string, mixed>|null $params
     * @return array<string, mixed>
     */
    public function designOptions(?array $params = null): array
    {
        return $this->post(self::BASE . '/design-options', $params);
    }

    /**
     * List supported collection payment methods.
     *
     * @param array<string, mixed>|null $params
     * @return array<string, mixed>
     */
    public function supportedMethods(?array $params = null): array
    {
        return $this->post(self::BASE . '/supported-methods', $params);
    }
}
