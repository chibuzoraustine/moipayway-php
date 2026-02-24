<?php

declare(strict_types=1);

namespace Moipayway\Services\OmniChain;

use Moipayway\Services\BaseService;

/**
 * OmniChainStorageService — 2 endpoints
 *   POST omnichain/storage/upload
 *   POST omnichain/storage/details
 */
class StorageService extends BaseService
{
    private const BASE = 'omnichain/storage';

    /**
     * Upload a file to IPFS storage.
     *
     * @param string $filePath Absolute path to file
     * @param string|null $filename Override filename
     * @return array<string, mixed>
     */
    public function upload(string $filePath, ?string $filename = null): array
    {
        $multipart = [
            [
                'name' => 'file',
                'contents' => fopen($filePath, 'r'),
                'filename' => $filename ?? basename($filePath),
            ],
        ];
        return $this->postFormData(self::BASE . '/upload', $multipart);
    }

    /**
     * Get storage/IPFS file details.
     *
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function details(array $params): array
    {
        return $this->post(self::BASE . '/details', $params);
    }
}
