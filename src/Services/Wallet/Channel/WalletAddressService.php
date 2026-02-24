<?php

declare(strict_types=1);

namespace Moipayway\Services\Wallet\Channel;

use Moipayway\Services\BaseService;

/**
 * WalletAddressChannelService — 2 endpoints
 *   POST wallet/channel/wallet-address/supported-tokens
 *   POST wallet/channel/wallet-address/generate
 */
class WalletAddressService extends BaseService
{
    private const BASE = 'wallet/channel/wallet-address';

    /** @param array<string, mixed>|null $params @return array<string, mixed> */
    public function supportedTokens(?array $params = null): array
    {
        return $this->post(self::BASE . '/supported-tokens', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function generate(array $params): array
    {
        return $this->post(self::BASE . '/generate', $params);
    }
}
