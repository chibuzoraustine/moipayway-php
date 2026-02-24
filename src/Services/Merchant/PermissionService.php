<?php

declare(strict_types=1);

namespace Moipayway\Services\Merchant;

use Moipayway\Services\BaseService;

/**
 * MerchantPermissionService — 4 endpoints
 *   POST account/merchant/team/permission/add
 *   POST account/merchant/team/permission/update
 *   POST account/merchant/team/permission/remove
 *   POST account/merchant/team/permission/view
 */
class PermissionService extends BaseService
{
    private const BASE = 'account/merchant/team/permission';

    /**
     * Add a permission to a team member.
     *
     * @param array{meta: array{team_id: string, permission: string}} $params
     * @return array<string, mixed>
     */
    public function add(array $params): array
    {
        return $this->post(self::BASE . '/add', $params);
    }

    /**
     * Update a team member's permission.
     *
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function update(array $params): array
    {
        return $this->post(self::BASE . '/update', $params);
    }

    /**
     * Remove a permission from a team member.
     *
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function remove(array $params): array
    {
        return $this->post(self::BASE . '/remove', $params);
    }

    /**
     * View team permissions.
     *
     * @param array<string, mixed>|null $params
     * @return array<string, mixed>
     */
    public function view(?array $params = null): array
    {
        return $this->post(self::BASE . '/view', $params);
    }
}
