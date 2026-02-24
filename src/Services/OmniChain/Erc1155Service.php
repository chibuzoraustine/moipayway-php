<?php

declare(strict_types=1);

namespace Moipayway\Services\OmniChain;

use Moipayway\Services\BaseService;

/**
 * OmniChainErc1155Service — 7 endpoints
 *   POST omnichain/tokenization/erc1155/deploy, transactions, balance, mint, burn, transfer
 *   GET  omnichain/tokenization/erc20/chains (shared)
 */
class Erc1155Service extends BaseService
{
    private const BASE = 'omnichain/tokenization/erc1155';

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function deploy(array $params): array
    {
        return $this->post(self::BASE . '/deploy', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function transactions(array $params): array
    {
        return $this->post(self::BASE . '/transactions', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function balance(array $params): array
    {
        return $this->post(self::BASE . '/balance', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function mint(array $params): array
    {
        return $this->post(self::BASE . '/mint', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function burn(array $params): array
    {
        return $this->post(self::BASE . '/burn', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function transfer(array $params): array
    {
        return $this->post(self::BASE . '/transfer', $params);
    }

    /** @return array<string, mixed> */
    public function chains(): array
    {
        return $this->get('omnichain/tokenization/erc20/chains');
    }
}
