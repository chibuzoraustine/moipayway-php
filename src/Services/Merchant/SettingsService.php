<?php

declare(strict_types=1);

namespace Moipayway\Services\Merchant;

use Moipayway\Services\BaseService;

/**
 * MerchantSettingsService — 2 endpoints
 *   POST account/merchant/update-notification
 *   POST account/merchant/resend-webhook
 */
class SettingsService extends BaseService
{
    /**
     * Update merchant notification settings (webhook URL, secret, email).
     *
     * @param array{meta: array{webhook_url?: string, webhook_secret?: string, email?: string}} $params
     * @return array<string, mixed>
     */
    public function updateNotification(array $params): array
    {
        return $this->post('account/merchant/update-notification', $params);
    }

    /**
     * Resend a webhook for a specific order.
     *
     * @param array{order_reference_code: string} $params
     * @return array<string, mixed>
     */
    public function resendWebhook(array $params): array
    {
        return $this->post('account/merchant/resend-webhook', $params);
    }
}
