<?php

declare(strict_types=1);

namespace Moipayway\Services\Merchant;

use Moipayway\Services\BaseService;

/**
 * MerchantSubscriptionService — 5 endpoints
 *   POST account/merchant/product/subscription/class
 *   POST account/merchant/product/subscription/class-product-type
 *   POST account/merchant/product/subscription/initiate
 *   POST account/merchant/product/subscription/finalise
 *   POST account/merchant/product/subscription/history
 */
class SubscriptionService extends BaseService
{
    private const BASE = 'account/merchant/product/subscription';

    /**
     * List subscription classes.
     *
     * @param array{meta?: array{category?: string}}|null $params
     * @return array<string, mixed>
     */
    public function class_(?array $params = null): array
    {
        return $this->post(self::BASE . '/class', $params);
    }

    /**
     * List class product types.
     *
     * @param array<string, mixed>|null $params
     * @return array<string, mixed>
     */
    public function classProductType(?array $params = null): array
    {
        return $this->post(self::BASE . '/class-product-type', $params);
    }

    /**
     * Initiate a subscription.
     *
     * @param array{meta: array{class: string, wallet_id: string, renew?: string}} $params
     * @return array<string, mixed>
     */
    public function initiate(array $params): array
    {
        return $this->post(self::BASE . '/initiate', $params);
    }

    /**
     * Finalise a subscription.
     *
     * @param array{order_reference_code: string} $params
     * @return array<string, mixed>
     */
    public function finalise(array $params): array
    {
        return $this->post(self::BASE . '/finalise', $params);
    }

    /**
     * View subscription history.
     *
     * @param array<string, mixed>|null $params
     * @return array<string, mixed>
     */
    public function history(?array $params = null): array
    {
        return $this->post(self::BASE . '/history', $params);
    }
}
