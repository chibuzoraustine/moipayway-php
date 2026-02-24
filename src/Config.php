<?php

declare(strict_types=1);

namespace Moipayway;

/**
 * MoiPayWay SDK Configuration.
 *
 * Handles configuration resolution with sensible defaults.
 * Keys are optional at construction time; at least one of secretKey or publicKey must be provided.
 */
final class Config
{
    public const BASE_URL_PRODUCTION = 'https://api.moipayway.com/api/';
    public const BASE_URL_SANDBOX   = 'https://dev.moipayway.co/api/';

    public const DEFAULT_TIMEOUT         = 30000;
    public const DEFAULT_CONNECT_TIMEOUT = 10000;
    public const OMNICHAIN_TIMEOUT       = 60000;

    public const DEFAULT_MAX_RETRIES   = 3;
    public const DEFAULT_BASE_DELAY    = 1000;
    public const DEFAULT_MAX_DELAY     = 30000;
    public const DEFAULT_JITTER_FACTOR = 0.5;
    public const DEFAULT_RETRY_ON      = [429, 500, 502, 503, 504];

    /** Fields that must be redacted from logs */
    public const SENSITIVE_FIELDS = [
        'Authorization',
        'sender_private_key',
        'card_details',
        'pan',
        'cvv',
        'pin',
        'otp',
        'code',
        'webhook_secret',
    ];

    public ?string $secretKey;
    public ?string $publicKey;
    public string  $baseUrl;
    public int     $timeout;
    public int     $connectTimeout;

    // Retry config
    public int   $maxRetries;
    public int   $baseDelay;
    public int   $maxDelay;
    public float $jitterFactor;
    /** @var int[] */
    public array $retryOn;
    public bool  $retryOnNetwork;

    /** @var LoggerInterface|null */
    public ?LoggerInterface $logger;

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $this->secretKey = $config['secretKey'] ?? null;
        $this->publicKey = $config['publicKey'] ?? null;

        if ($this->secretKey === null && $this->publicKey === null) {
            throw new \InvalidArgumentException(
                'At least one of secretKey or publicKey is required to initialize the MoiPayWay SDK'
            );
        }

        $this->baseUrl        = $config['baseUrl'] ?? self::BASE_URL_PRODUCTION;
        $this->timeout        = $config['timeout'] ?? self::DEFAULT_TIMEOUT;
        $this->connectTimeout = $config['connectTimeout'] ?? self::DEFAULT_CONNECT_TIMEOUT;

        $retry = $config['retry'] ?? [];
        $this->maxRetries   = $retry['maxRetries'] ?? self::DEFAULT_MAX_RETRIES;
        $this->baseDelay    = $retry['baseDelay'] ?? self::DEFAULT_BASE_DELAY;
        $this->maxDelay     = $retry['maxDelay'] ?? self::DEFAULT_MAX_DELAY;
        $this->jitterFactor = $retry['jitterFactor'] ?? self::DEFAULT_JITTER_FACTOR;
        $this->retryOn      = $retry['retryOn'] ?? self::DEFAULT_RETRY_ON;
        $this->retryOnNetwork = $retry['retryOnNetwork'] ?? true;

        $this->logger = $config['logger'] ?? null;

        // Ensure baseUrl ends with /
        if (!str_ends_with($this->baseUrl, '/')) {
            $this->baseUrl .= '/';
        }
    }
}
