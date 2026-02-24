<?php

declare(strict_types=1);

namespace Moipayway\Services\OmniChain;

use Moipayway\Services\BaseService;

/**
 * OmniChainWalletService — 11 endpoints
 *   POST omnichain/wallet/create, generate-address, balance,
 *   balance/stablecoin, transactions, transfer/native-token,
 *   transfer/stablecoin, transfer/stablecoin/by-relayer,
 *   gas/estimate, transaction/sign, transaction/broadcast
 */
class WalletService extends BaseService
{
    private const BASE = 'omnichain/wallet';

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function create(array $params): array
    {
        return $this->post(self::BASE . '/create', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function generateAddress(array $params): array
    {
        return $this->post(self::BASE . '/generate-address', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function balance(array $params): array
    {
        return $this->post(self::BASE . '/balance', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function stablecoinBalance(array $params): array
    {
        return $this->post(self::BASE . '/balance/stablecoin', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function transactions(array $params): array
    {
        return $this->post(self::BASE . '/transactions', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function transferNative(array $params): array
    {
        return $this->post(self::BASE . '/transfer/native-token', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function transferStablecoin(array $params): array
    {
        return $this->post(self::BASE . '/transfer/stablecoin', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function transferStablecoinByRelayer(array $params): array
    {
        return $this->post(self::BASE . '/transfer/stablecoin/by-relayer', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function estimateGas(array $params): array
    {
        return $this->post(self::BASE . '/gas/estimate', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function signTransaction(array $params): array
    {
        return $this->post(self::BASE . '/transaction/sign', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function broadcastTransaction(array $params): array
    {
        return $this->post(self::BASE . '/transaction/broadcast', $params);
    }
}
