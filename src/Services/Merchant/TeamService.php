<?php

declare(strict_types=1);

namespace Moipayway\Services\Merchant;

use Moipayway\Services\BaseService;

/**
 * MerchantTeamService — 5 endpoints
 *   POST account/merchant/team/add
 *   POST account/merchant/team/update
 *   POST account/merchant/team/view
 *   POST account/merchant/team/remove
 *   POST account/merchant/team/logs
 */
class TeamService extends BaseService
{
    private const BASE = 'account/merchant/team';

    /**
     * Add a team member.
     *
     * @param array{meta: array{email: string, firstname: string, lastname: string, phone?: string}} $params
     * @return array<string, mixed>
     */
    public function add(array $params): array
    {
        return $this->post(self::BASE . '/add', $params);
    }

    /**
     * Update a team member.
     *
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function update(array $params): array
    {
        return $this->post(self::BASE . '/update', $params);
    }

    /**
     * View team members.
     *
     * @param array<string, mixed>|null $params
     * @return array<string, mixed>
     */
    public function view(?array $params = null): array
    {
        return $this->post(self::BASE . '/view', $params);
    }

    /**
     * Remove a team member.
     *
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function remove(array $params): array
    {
        return $this->post(self::BASE . '/remove', $params);
    }

    /**
     * View team activity logs.
     *
     * @param array<string, mixed>|null $params
     * @return array<string, mixed>
     */
    public function logs(?array $params = null): array
    {
        return $this->post(self::BASE . '/logs', $params);
    }
}
