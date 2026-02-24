<?php

declare(strict_types=1);

namespace Moipayway;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\TransferException;
use GuzzleHttp\RequestOptions;
use Moipayway\Errors\ErrorFactory;
use Moipayway\Errors\MoipaywayError;
use Moipayway\Errors\NetworkError;
use Moipayway\Errors\RateLimitError;
use Psr\Http\Message\ResponseInterface;

/**
 * HTTP transport layer — single entry point for all API calls.
 *
 * Uses Guzzle 7+ with retry logic, request/response interceptors, and multipart support.
 */
final class HttpClient
{
    private string $baseUrl;
    private ?string $token = null;
    private Config $config;
    private Client $guzzle;

    public function __construct(Config $config)
    {
        $this->config = $config;
        $this->baseUrl = $config->baseUrl;
        $this->guzzle = new Client([
            'timeout' => $config->timeout / 1000,
            'connect_timeout' => $config->connectTimeout / 1000,
        ]);
    }

    // ── Token Management ──────────────────────────────────────────────

    /** Set the bearer token for authenticated requests */
    public function setToken(?string $token): void
    {
        $this->token = $token;
        $this->config->logger?->info('Token action', ['action' => $token ? 'set' : 'cleared']);
    }

    /** Get the current bearer token */
    public function getToken(): ?string
    {
        return $this->token;
    }

    // ── Config Setters ────────────────────────────────────────────────

    /** Update the base URL */
    public function setBaseUrl(string $url): void
    {
        $this->baseUrl = str_ends_with($url, '/') ? $url : $url . '/';
    }

    /** Update the secret key at runtime */
    public function setSecretKey(string $key): void
    {
        $this->config->secretKey = $key;
        $this->config->logger?->info('Secret key updated');
    }

    /** Get the current secret key */
    public function getSecretKey(): ?string
    {
        return $this->config->secretKey;
    }

    /** Update the public key at runtime */
    public function setPublicKey(string $key): void
    {
        $this->config->publicKey = $key;
        $this->config->logger?->info('Public key updated');
    }

    /** Get the current public key */
    public function getPublicKey(): ?string
    {
        return $this->config->publicKey;
    }

    // ── Public HTTP Methods ───────────────────────────────────────────

    /**
     * Execute a GET request.
     *
     * @param array<string, string>|null $params Query parameters
     * @return array<string, mixed>
     */
    public function get(string $path, ?array $params = null): array
    {
        $url = $this->buildUrl($path);
        if ($params !== null) {
            $url .= '?' . http_build_query($params);
        }
        return $this->requestWithRetry('GET', $url);
    }

    /**
     * Execute a POST request with JSON body.
     *
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function post(string $path, ?array $body = null): array
    {
        $url = $this->buildUrl($path);
        return $this->requestWithRetry('POST', $url, $body);
    }

    /**
     * Execute a POST request with multipart form data.
     *
     * @param array<int, array<string, mixed>> $multipart Guzzle multipart format
     * @return array<string, mixed>
     */
    public function postFormData(string $path, array $multipart): array
    {
        $url = $this->buildUrl($path);
        return $this->requestWithRetry('POST', $url, $multipart, true);
    }

    // ── Private Methods ───────────────────────────────────────────────

    private function buildUrl(string $path): string
    {
        $cleanPath = ltrim($path, '/');
        return $this->baseUrl . $cleanPath;
    }

    /**
     * @return array<string, string>
     */
    private function buildHeaders(bool $isMultipart): array
    {
        $headers = [
            'Accept' => 'application/json',
        ];

        if (!$isMultipart) {
            $headers['Content-Type'] = 'application/json';
        }

        if ($this->token !== null) {
            $headers['Authorization'] = 'Bearer ' . $this->token;
        }

        return $headers;
    }

    /**
     * Execute a request with automatic retry for retryable errors.
     *
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     * @throws MoipaywayError
     */
    private function requestWithRetry(
        string $method,
        string $url,
        mixed $body = null,
        bool $isMultipart = false,
    ): array {
        $maxRetries = $this->config->maxRetries;
        $lastError = null;

        for ($attempt = 0; $attempt <= $maxRetries; $attempt++) {
            try {
                return $this->executeRequest($method, $url, $body, $isMultipart);
            } catch (\Throwable $error) {
                $lastError = $error;

                // Don't retry if we've exhausted attempts
                if ($attempt >= $maxRetries) {
                    break;
                }

                // Check if error is retryable
                if (!$this->isRetryable($error)) {
                    break;
                }

                // Calculate delay with exponential backoff + jitter
                $delay = $this->calculateDelay($attempt);

                $this->config->logger?->warn('Retry attempt', [
                    'attempt' => $attempt + 1,
                    'delay_ms' => $delay,
                    'error' => $error->getMessage(),
                ]);

                usleep((int) ($delay * 1000)); // Convert ms to microseconds

                // For RateLimitError, respect retryAfter
                if ($error instanceof RateLimitError && $error->retryAfter > 0) {
                    sleep($error->retryAfter);
                }
            }
        }

        if ($lastError instanceof MoipaywayError) {
            throw $lastError;
        }
        throw new NetworkError($lastError?->getMessage() ?? 'Unknown error');
    }

    /**
     * Execute a single HTTP request.
     *
     * @param mixed $body
     * @return array<string, mixed>
     * @throws MoipaywayError
     */
    private function executeRequest(
        string $method,
        string $url,
        mixed $body = null,
        bool $isMultipart = false,
    ): array {
        $headers = $this->buildHeaders($isMultipart);
        $startTime = microtime(true);

        $this->config->logger?->debug('Request sent', [
            'method' => $method,
            'path' => str_replace($this->baseUrl, '', $url),
            'body' => $this->redactSensitiveData($body),
        ]);

        $options = [
            RequestOptions::HEADERS => $headers,
            RequestOptions::HTTP_ERRORS => false, // We handle errors ourselves
        ];

        if ($isMultipart && $body !== null) {
            // Remove Content-Type — Guzzle sets it for multipart
            unset($options[RequestOptions::HEADERS]['Content-Type']);
            $options[RequestOptions::MULTIPART] = $body;
        } elseif ($body !== null) {
            $options[RequestOptions::JSON] = $body;
        }

        try {
            $response = $this->guzzle->request($method, $url, $options);
        } catch (ConnectException $e) {
            $isTimeout = str_contains($e->getMessage(), 'timed out')
                || str_contains($e->getMessage(), 'timeout');
            throw new NetworkError(
                $isTimeout
                ? "Request timeout after {$this->config->timeout}ms"
                : ($e->getMessage() ?: 'Network request failed'),
                $isTimeout,
            );
        } catch (TransferException $e) {
            throw new NetworkError($e->getMessage() ?: 'Network request failed', false);
        }

        $latencyMs = (int) ((microtime(true) - $startTime) * 1000);

        // Parse response body
        $responseBody = $this->parseResponseBody($response);

        $this->config->logger?->debug('Response received', [
            'status' => $response->getStatusCode(),
            'response_code' => $responseBody['response_code'] ?? null,
            'latency_ms' => $latencyMs,
        ]);

        $statusCode = $response->getStatusCode();

        // Handle rate limit
        if ($statusCode === 429) {
            $retryAfterHeader = $response->getHeaderLine('Retry-After');
            $retryAfter = $retryAfterHeader !== '' ? (int) $retryAfterHeader : 0;
            throw new RateLimitError(
                $responseBody['message'] ?? 'Rate limit exceeded',
                $responseBody,
                $retryAfter,
            );
        }

        // Handle error responses
        if ($statusCode >= 400) {
            $apiError = ErrorFactory::createApiError($statusCode, $responseBody);

            $this->config->logger?->error('Error thrown', [
                'error_class' => get_class($apiError),
                'message' => $apiError->getMessage(),
                'response_code' => $apiError->responseCode,
            ]);

            throw $apiError;
        }

        return $responseBody;
    }

    /** Check if an error is retryable */
    private function isRetryable(\Throwable $error): bool
    {
        if ($error instanceof MoipaywayError) {
            return $error->isRetryable;
        }
        if ($this->config->retryOnNetwork && $error instanceof NetworkError) {
            return true;
        }
        return false;
    }

    /** Calculate retry delay: min(baseDelay * 2^attempt, maxDelay) + jitter */
    private function calculateDelay(int $attempt): float
    {
        $exponentialDelay = min(
            $this->config->baseDelay * pow(2, $attempt),
            $this->config->maxDelay,
        );
        $jitter = (float) rand(0, (int) ($exponentialDelay * $this->config->jitterFactor));
        return $exponentialDelay + $jitter;
    }

    /**
     * Parse the response body as JSON.
     *
     * @return array<string, mixed>
     */
    private function parseResponseBody(ResponseInterface $response): array
    {
        $body = (string) $response->getBody();
        if ($body === '') {
            return [
                'status' => 'error',
                'message' => 'Empty response body',
                'response_code' => $response->getStatusCode(),
            ];
        }

        try {
            /** @var array<string, mixed> */
            return json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return [
                'status' => 'error',
                'message' => 'Invalid JSON response',
                'response_code' => $response->getStatusCode(),
            ];
        }
    }

    /** Redact sensitive fields from data for logging */
    private function redactSensitiveData(mixed $data): mixed
    {
        if ($data === null || !is_array($data)) {
            return $data;
        }

        $redacted = [];
        foreach ($data as $key => $value) {
            if (in_array($key, Config::SENSITIVE_FIELDS, true)) {
                $redacted[$key] = '[REDACTED]';
            } elseif (is_array($value)) {
                $redacted[$key] = $this->redactSensitiveData($value);
            } else {
                $redacted[$key] = $value;
            }
        }
        return $redacted;
    }
}
