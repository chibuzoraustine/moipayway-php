<?php

declare(strict_types=1);

namespace Moipayway\Services\Merchant;

use Moipayway\Services\BaseService;

/**
 * MerchantProductService — 2 endpoints
 *   POST account/merchant/product/update
 *   POST account/merchant/product/view
 */
class ProductService extends BaseService
{
    /**
     * Activate or deactivate a product.
     *
     * @param array{meta: array{product: string, action: string}} $params
     * @return array<string, mixed>
     */
    public function update(array $params): array
    {
        return $this->post('account/merchant/product/update', $params);
    }

    /**
     * View product details and status.
     *
     * @param array{meta?: array{product?: string}}|null $params
     * @return array<string, mixed>
     */
    public function view(?array $params = null): array
    {
        return $this->post('account/merchant/product/view', $params);
    }
}
