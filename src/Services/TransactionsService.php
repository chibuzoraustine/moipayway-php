<?php

declare(strict_types=1);

namespace Moipayway\Services;

/**
 * TransactionsService — 1 endpoint
 *   POST transaction/list
 */
class TransactionsService extends BaseService
{
    /**
     * List transactions with filtering and pagination.
     *
     * @param array<string, mixed>|null $params
     * @return array<string, mixed>
     */
    public function list(?array $params = null): array
    {
        return $this->post('transaction/list', $params);
    }
}
