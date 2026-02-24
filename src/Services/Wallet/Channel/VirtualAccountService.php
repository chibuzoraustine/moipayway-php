<?php

declare(strict_types=1);

namespace Moipayway\Services\Wallet\Channel;

use Moipayway\Services\BaseService;

/**
 * VirtualAccountChannelService — 5 endpoints
 *   POST wallet/channel/virtual-account/{details, supported-currencies,
 *   supported-institutions, generate, resubscribe}
 */
class VirtualAccountService extends BaseService
{
    private const BASE = 'wallet/channel/virtual-account';

    /** @param array<string, mixed>|null $params @return array<string, mixed> */
    public function details(?array $params = null): array
    {
        return $this->post(self::BASE . '/details', $params);
    }

    /** @param array<string, mixed>|null $params @return array<string, mixed> */
    public function supportedCurrencies(?array $params = null): array
    {
        return $this->post(self::BASE . '/supported-currencies', $params);
    }

    /** @param array<string, mixed>|null $params @return array<string, mixed> */
    public function supportedInstitutions(?array $params = null): array
    {
        return $this->post(self::BASE . '/supported-institutions', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function generate(array $params): array
    {
        return $this->post(self::BASE . '/generate', $params);
    }

    /** @param array<string, mixed> $params @return array<string, mixed> */
    public function resubscribe(array $params): array
    {
        return $this->post(self::BASE . '/resubscribe', $params);
    }
}
