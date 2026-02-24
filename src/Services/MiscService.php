<?php

declare(strict_types=1);

namespace Moipayway\Services;

/**
 * MiscService — 8 endpoints
 *   POST codes, products, actions, countries, state-province-region,
 *   payment-purpose, file-upload, supported-currencies
 */
class MiscService extends BaseService
{
    /**
     * Retrieve currency/bank codes.
     *
     * @param array{meta?: array{type?: string, currency?: string}}|null $params
     * @return array<string, mixed>
     */
    public function codes(?array $params = null): array
    {
        return $this->post('codes', $params);
    }

    /**
     * List available products.
     *
     * @return array<string, mixed>
     */
    public function products(): array
    {
        return $this->post('products');
    }

    /**
     * List available actions.
     *
     * @return array<string, mixed>
     */
    public function actions(): array
    {
        return $this->post('actions');
    }

    /**
     * List countries.
     *
     * @param array{meta?: array{country_code?: string}}|null $params
     * @return array<string, mixed>
     */
    public function countries(?array $params = null): array
    {
        return $this->post('countries', $params);
    }

    /**
     * List states/provinces/regions for a country.
     *
     * @param array{meta: array{country_code: string}} $params
     * @return array<string, mixed>
     */
    public function stateProvinceRegion(array $params): array
    {
        return $this->post('state-province-region', $params);
    }

    /**
     * List payment purposes.
     *
     * @return array<string, mixed>
     */
    public function paymentPurpose(): array
    {
        return $this->post('payment-purpose');
    }

    /**
     * Upload a file (multipart).
     *
     * @param string $filePath Absolute path to file
     * @param string|null $filename Override filename
     * @return array<string, mixed>
     */
    public function fileUpload(string $filePath, ?string $filename = null): array
    {
        $multipart = [
            [
                'name' => 'file',
                'contents' => fopen($filePath, 'r'),
                'filename' => $filename ?? basename($filePath),
            ],
        ];
        return $this->postFormData('file-upload', $multipart);
    }

    /**
     * List supported currencies.
     *
     * @param array{currency_code?: string, type?: string, filter_based_uncreated_main_wallet?: string}|null $params
     * @return array<string, mixed>
     */
    public function supportedCurrencies(?array $params = null): array
    {
        return $this->post('supported-currencies', $params);
    }
}
