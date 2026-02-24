<?php

declare(strict_types=1);

namespace Moipayway\Services;

use Moipayway\HttpClient;

/**
 * BaseService — abstract foundation for all service modules.
 * Provides typed HTTP convenience methods to service implementations.
 */
abstract class BaseService
{
    protected HttpClient $http;

    public function __construct(HttpClient $httpClient)
    {
        $this->http = $httpClient;
    }

    /**
     * POST request returning the full API response envelope.
     *
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    protected function post(string $path, ?array $body = null): array
    {
        return $this->http->post($path, $body);
    }

    /**
     * GET request returning the full API response envelope.
     *
     * @param array<string, string>|null $params
     * @return array<string, mixed>
     */
    protected function get(string $path, ?array $params = null): array
    {
        return $this->http->get($path, $params);
    }

    /**
     * POST with multipart form data.
     *
     * @param array<int, array<string, mixed>> $multipart
     * @return array<string, mixed>
     */
    protected function postFormData(string $path, array $multipart): array
    {
        return $this->http->postFormData($path, $multipart);
    }
}
