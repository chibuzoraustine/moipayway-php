<?php

declare(strict_types=1);

namespace Moipayway\Services\Wallet\Channel;

use Moipayway\Services\BaseService;

/**
 * BankChannelService — 22 endpoints
 *   POST wallet/channel/transfer-recipient/bank/{add, resolve, details,
 *   supported-route-type, supported-currencies, institutions,
 *   countries, sample-account, requirements}
 */
class BankService extends BaseService
{
    private const BASE = 'wallet/channel/transfer-recipient/bank';

    /**
     * Add a bank transfer recipient.
     *
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function add(array $params): array
    {
        return $this->post(self::BASE . '/add', $params);
    }

    /**
     * Resolve a bank account.
     *
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function resolve(array $params): array
    {
        return $this->post(self::BASE . '/resolve', $params);
    }

    /**
     * Get bank transfer recipient details.
     *
     * @param array<string, mixed>|null $params
     * @return array<string, mixed>
     */
    public function details(?array $params = null): array
    {
        return $this->post(self::BASE . '/details', $params);
    }

    /**
     * Get supported route types.
     *
     * @param array<string, mixed>|null $params
     * @return array<string, mixed>
     */
    public function supportedRouteType(?array $params = null): array
    {
        return $this->post(self::BASE . '/supported-route-type', $params);
    }

    /**
     * Get supported currencies for bank transfers.
     *
     * @param array<string, mixed>|null $params
     * @return array<string, mixed>
     */
    public function supportedCurrencies(?array $params = null): array
    {
        return $this->post(self::BASE . '/supported-currencies', $params);
    }

    /**
     * Get banking institutions.
     *
     * @param array<string, mixed>|null $params
     * @return array<string, mixed>
     */
    public function institutions(?array $params = null): array
    {
        return $this->post(self::BASE . '/institutions', $params);
    }

    /**
     * Get supported countries.
     *
     * @param array<string, mixed>|null $params
     * @return array<string, mixed>
     */
    public function countries(?array $params = null): array
    {
        return $this->post(self::BASE . '/countries', $params);
    }

    /**
     * Get a sample account for testing.
     *
     * @param array<string, mixed>|null $params
     * @return array<string, mixed>
     */
    public function sampleAccount(?array $params = null): array
    {
        return $this->post(self::BASE . '/sample-account', $params);
    }

    /**
     * Get requirements for a bank transfer recipient.
     *
     * @param array{meta: array{currency: string, country?: string, route_type?: string}} $params
     * @return array<string, mixed>
     */
    public function requirements(array $params): array
    {
        return $this->post(self::BASE . '/requirements', $params);
    }
}
