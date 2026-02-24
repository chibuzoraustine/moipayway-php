<?php

declare(strict_types=1);

namespace Moipayway\Services\Wallet\Channel;

use Moipayway\Services\BaseService;

/**
 * MobileMoneyChannelService — 6 endpoints
 *   POST wallet/channel/transfer-recipient/mobile-money/{supported-networks,
 *   supported-countries, supported-currencies, sample-account, add, details}
 */
class MobileMoneyService extends BaseService
{
    private const BASE = 'wallet/channel/transfer-recipient/mobile-money';

    /** @param array<string, mixed>|null $params @return array<string, mixed> */
    public function supportedNetworks(?array $params = null): array
    {
        return $this->post(self::BASE . '/supported-networks', $params);
    }

    /** @param array<string, mixed>|null $params @return array<string, mixed> */
    public function supportedCountries(?array $params = null): array
    {
        return $this->post(self::BASE . '/supported-countries', $params);
    }

    /** @param array<string, mixed>|null $params @return array<string, mixed> */
    public function supportedCurrencies(?array $params = null): array
    {
        return $this->post(self::BASE . '/supported-currencies', $params);
    }

    /** @param array<string, mixed>|null $params @return array<string, mixed> */
    public function sampleAccount(?array $params = null): array
    {
        return $this->post(self::BASE . '/sample-account', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function add(array $params): array
    {
        return $this->post(self::BASE . '/add', $params);
    }

    /** @param array<string, mixed>|null $params @return array<string, mixed> */
    public function details(?array $params = null): array
    {
        return $this->post(self::BASE . '/details', $params);
    }
}
