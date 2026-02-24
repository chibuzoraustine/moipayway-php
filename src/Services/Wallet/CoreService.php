<?php

declare(strict_types=1);

namespace Moipayway\Services\Wallet;

use Moipayway\Services\BaseService;

/**
 * WalletCoreService — 3 endpoints
 *   POST wallet/create
 *   POST wallet/details
 *   POST wallet/update (3 variants: name, holder, settlement)
 */
class CoreService extends BaseService
{
    /**
     * Create a new wallet.
     *
     * @param array{code: string, meta?: array{name?: string, user_id?: string}} $params
     * @return array<string, mixed>
     */
    public function create(array $params): array
    {
        return $this->post('wallet/create', $params);
    }

    /**
     * Get wallet details (supports pagination and filters).
     *
     * @param array<string, mixed>|null $params
     * @return array<string, mixed>
     */
    public function details(?array $params = null): array
    {
        return $this->post('wallet/details', $params);
    }

    /**
     * Update wallet (name, holder, or settlement account).
     *
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function update(array $params): array
    {
        return $this->post('wallet/update', $params);
    }
}
