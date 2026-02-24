<?php

declare(strict_types=1);

namespace Moipayway\Services;

/**
 * UserService — 3 endpoints
 *   POST user/create
 *   POST user/update
 *   POST user/view
 */
class UserService extends BaseService
{
    /**
     * Create a merchant user.
     *
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function create(array $params): array
    {
        return $this->post('user/create', $params);
    }

    /**
     * Update a merchant user.
     *
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function update(array $params): array
    {
        return $this->post('user/update', $params);
    }

    /**
     * View merchant users.
     *
     * @param array<string, mixed>|null $params
     * @return array<string, mixed>
     */
    public function view(?array $params = null): array
    {
        return $this->post('user/view', $params);
    }
}
