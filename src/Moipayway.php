<?php

declare(strict_types=1);

namespace Moipayway;

use Moipayway\Services\AuthenticationService;
use Moipayway\Services\MiscService;
use Moipayway\Services\UserService;
use Moipayway\Services\TransactionsService;
use Moipayway\Services\StimulationService;
use Moipayway\Services\Merchant\ProductService as MerchantProductService;
use Moipayway\Services\Merchant\SubscriptionService as MerchantSubscriptionService;
use Moipayway\Services\Merchant\SettingsService as MerchantSettingsService;
use Moipayway\Services\Merchant\TeamService as MerchantTeamService;
use Moipayway\Services\Merchant\PermissionService as MerchantPermissionService;
use Moipayway\Services\Verification\NigeriaService as VerificationNigeriaService;
use Moipayway\Services\Verification\GeneralService as VerificationGeneralService;
use Moipayway\Services\Verification\BiometricService as VerificationBiometricService;
use Moipayway\Services\OmniChain\WalletService as OmniChainWalletService;
use Moipayway\Services\OmniChain\Erc20Service;
use Moipayway\Services\OmniChain\Erc721Service;
use Moipayway\Services\OmniChain\Erc1155Service;
use Moipayway\Services\OmniChain\StorageService as OmniChainStorageService;
use Moipayway\Services\Wallet\CoreService as WalletCoreService;
use Moipayway\Services\Wallet\Channel\BankService as WalletBankService;
use Moipayway\Services\Wallet\Channel\MobileMoneyService as WalletMobileMoneyService;
use Moipayway\Services\Wallet\Channel\VirtualAccountService as WalletVirtualAccountService;
use Moipayway\Services\Wallet\Channel\WalletAddressService;
use Moipayway\Services\Wallet\MpwtService;
use Moipayway\Services\Collection\ManagerService as CollectionManagerService;
use Moipayway\Services\Collection\MethodService as CollectionMethodService;
use Moipayway\Services\Transfer\DirectService as TransferDirectService;
use Moipayway\Services\Transfer\CrossService as TransferCrossService;
use Moipayway\Services\Exchange\FiatToFiatService;
use Moipayway\Services\Exchange\FiatToCryptoService;
use Moipayway\Services\Exchange\CryptoToFiatService;
use Moipayway\Services\Exchange\CryptoToCryptoService;
use Moipayway\Utils\Webhook;

/**
 * MoiPayWay PHP SDK — main client entry point.
 *
 * Provides grouped service accessors following the pattern:
 *   $client->authentication()->initiate([...])
 *   $client->merchant()->product()->view()
 *   $client->wallet()->core()->create([...])
 *
 * Services are lazily initialized on first access.
 *
 * @example
 * ```php
 * $client = new \Moipayway\Moipayway(['publicKey' => 'pk_...']);
 *
 * // Authenticate
 * $client->authentication()->initiate(['email' => 'user@example.com', 'type' => 'merchant']);
 * $client->authentication()->connect(['email' => 'user@example.com', 'code' => '123456']);
 *
 * // Set secret key obtained from authentication
 * $client->setSecretKey('sk_...');
 *
 * // Use services
 * $wallets = $client->wallet()->core()->details();
 * ```
 */
class Moipayway
{
    private HttpClient $httpClient;

    // ── Lazy Service Instances ────────────────────────────────────
    private ?AuthenticationService $authenticationService = null;
    private ?MiscService $miscService = null;
    private ?UserService $userService = null;
    private ?TransactionsService $transactionsService = null;
    private ?StimulationService $stimulationService = null;

    // Merchant group
    private ?MerchantProductService $merchantProductService = null;
    private ?MerchantSubscriptionService $merchantSubscriptionService = null;
    private ?MerchantSettingsService $merchantSettingsService = null;
    private ?MerchantTeamService $merchantTeamService = null;
    private ?MerchantPermissionService $merchantPermissionService = null;

    // Verification group
    private ?VerificationNigeriaService $verificationNigeriaService = null;
    private ?VerificationGeneralService $verificationGeneralService = null;
    private ?VerificationBiometricService $verificationBiometricService = null;

    // OmniChain group
    private ?OmniChainWalletService $omnichainWalletService = null;
    private ?Erc20Service $erc20Service = null;
    private ?Erc721Service $erc721Service = null;
    private ?Erc1155Service $erc1155Service = null;
    private ?OmniChainStorageService $omnichainStorageService = null;

    // Wallet group
    private ?WalletCoreService $walletCoreService = null;
    private ?WalletBankService $walletBankService = null;
    private ?WalletMobileMoneyService $walletMobileMoneyService = null;
    private ?WalletVirtualAccountService $walletVirtualAccountService = null;
    private ?WalletAddressService $walletAddressService = null;
    private ?MpwtService $mpwtService = null;

    // Collection group
    private ?CollectionManagerService $collectionManagerService = null;
    private ?CollectionMethodService $collectionMethodService = null;

    // Transfer group
    private ?TransferDirectService $transferDirectService = null;
    private ?TransferCrossService $transferCrossService = null;

    // Exchange group
    private ?FiatToFiatService $fiatToFiatService = null;
    private ?FiatToCryptoService $fiatToCryptoService = null;
    private ?CryptoToFiatService $cryptoToFiatService = null;
    private ?CryptoToCryptoService $cryptoToCryptoService = null;

    /**
     * Create a new MoiPayWay client instance.
     *
     * @param array<string, mixed> $config {
     *     @type string|null $secretKey  Secret key for authentication (optional, can be set later)
     *     @type string|null $publicKey  Public key for card encryption (optional, can be set later)
     *     @type string|null $baseUrl    Base URL for the API (default: production)
     *     @type int|null    $timeout    Request timeout in milliseconds (default: 30000)
     *     @type int|null    $connectTimeout TCP connect timeout in ms (default: 10000)
     *     @type array|null  $retry      Retry configuration array
     *     @type LoggerInterface|null $logger Optional logger instance
     * }
     */
    public function __construct(array $config)
    {
        $resolvedConfig = new Config($config);
        $this->httpClient = new HttpClient($resolvedConfig);
    }

    // ── Runtime Configuration Setters ─────────────────────────────

    /** Update the secret key at runtime */
    public function setSecretKey(string $key): void
    {
        $this->httpClient->setSecretKey($key);
    }

    /** Update the public key at runtime */
    public function setPublicKey(string $key): void
    {
        $this->httpClient->setPublicKey($key);
    }

    /** Update the base URL */
    public function setBaseUrl(string $url): void
    {
        $this->httpClient->setBaseUrl($url);
    }

    /** Set the bearer token for authenticated requests */
    public function setToken(string $token): void
    {
        $this->httpClient->setToken($token);
    }

    /** Get the current bearer token */
    public function getToken(): ?string
    {
        return $this->httpClient->getToken();
    }

    // ── Service Accessors (Lazy Initialization) ───────────────────

    /** Authentication service — initiate, connect, sign-out */
    public function authentication(): AuthenticationService
    {
        return $this->authenticationService ??= new AuthenticationService($this->httpClient);
    }

    /** Miscellaneous endpoints — codes, products, actions, countries, file upload, etc. */
    public function misc(): MiscService
    {
        return $this->miscService ??= new MiscService($this->httpClient);
    }

    /** User management — create, update, view */
    public function user(): UserService
    {
        return $this->userService ??= new UserService($this->httpClient);
    }

    /** Transaction listing and search */
    public function transactions(): TransactionsService
    {
        return $this->transactionsService ??= new TransactionsService($this->httpClient);
    }

    /** Stimulation (sandbox testing) — simulate collection, transfer, SVA events */
    public function stimulation(): StimulationService
    {
        return $this->stimulationService ??= new StimulationService($this->httpClient);
    }

    // ── Grouped Service Accessors ─────────────────────────────────

    /**
     * Merchant service group accessor.
     *
     * @return object{
     *     product: callable(): MerchantProductService,
     *     subscription: callable(): MerchantSubscriptionService,
     *     settings: callable(): MerchantSettingsService,
     *     team: callable(): MerchantTeamService,
     *     permission: callable(): MerchantPermissionService
     * }
     */
    public function merchant(): object
    {
        $httpClient = $this->httpClient;
        $self = $this;
        return new class ($self, $httpClient) {
            private Moipayway $client;
            private HttpClient $http;

            public function __construct(Moipayway $client, HttpClient $http)
            {
                $this->client = $client;
                $this->http = $http;
            }

            public function product(): MerchantProductService
            {
                return $this->client->merchantProduct();
            }

            public function subscription(): MerchantSubscriptionService
            {
                return $this->client->merchantSubscription();
            }

            public function settings(): MerchantSettingsService
            {
                return $this->client->merchantSettings();
            }

            public function team(): MerchantTeamService
            {
                return $this->client->merchantTeam();
            }

            public function permission(): MerchantPermissionService
            {
                return $this->client->merchantPermission();
            }
        };
    }

    /**
     * Verification service group accessor.
     */
    public function verification(): object
    {
        $self = $this;
        return new class ($self) {
            private Moipayway $client;

            public function __construct(Moipayway $client)
            {
                $this->client = $client;
            }

            public function nigeria(): VerificationNigeriaService
            {
                return $this->client->verificationNigeria();
            }

            public function general(): VerificationGeneralService
            {
                return $this->client->verificationGeneral();
            }

            public function biometric(): VerificationBiometricService
            {
                return $this->client->verificationBiometric();
            }
        };
    }

    /**
     * OmniChain service group accessor.
     */
    public function omnichain(): object
    {
        $self = $this;
        return new class ($self) {
            private Moipayway $client;

            public function __construct(Moipayway $client)
            {
                $this->client = $client;
            }

            public function wallet(): OmniChainWalletService
            {
                return $this->client->omnichainWallet();
            }

            public function erc20(): Erc20Service
            {
                return $this->client->omnichainErc20();
            }

            public function erc721(): Erc721Service
            {
                return $this->client->omnichainErc721();
            }

            public function erc1155(): Erc1155Service
            {
                return $this->client->omnichainErc1155();
            }

            public function storage(): OmniChainStorageService
            {
                return $this->client->omnichainStorage();
            }
        };
    }

    /**
     * Wallet service group accessor.
     */
    public function wallet(): object
    {
        $self = $this;
        return new class ($self) {
            private Moipayway $client;

            public function __construct(Moipayway $client)
            {
                $this->client = $client;
            }

            public function core(): WalletCoreService
            {
                return $this->client->walletCore();
            }

            public function bank(): WalletBankService
            {
                return $this->client->walletBank();
            }

            public function mobileMoney(): WalletMobileMoneyService
            {
                return $this->client->walletMobileMoney();
            }

            public function virtualAccount(): WalletVirtualAccountService
            {
                return $this->client->walletVirtualAccount();
            }

            public function walletAddress(): WalletAddressService
            {
                return $this->client->walletWalletAddress();
            }

            public function mpwt(): MpwtService
            {
                return $this->client->walletMpwt();
            }
        };
    }

    /**
     * Collection service group accessor.
     */
    public function collection(): object
    {
        $self = $this;
        return new class ($self) {
            private Moipayway $client;

            public function __construct(Moipayway $client)
            {
                $this->client = $client;
            }

            public function manager(): CollectionManagerService
            {
                return $this->client->collectionManager();
            }

            public function method(): CollectionMethodService
            {
                return $this->client->collectionMethod();
            }
        };
    }

    /**
     * Transfer service group accessor.
     */
    public function transfer(): object
    {
        $self = $this;
        return new class ($self) {
            private Moipayway $client;

            public function __construct(Moipayway $client)
            {
                $this->client = $client;
            }

            public function direct(): TransferDirectService
            {
                return $this->client->transferDirect();
            }

            public function cross(): TransferCrossService
            {
                return $this->client->transferCross();
            }
        };
    }

    /**
     * Exchange service group accessor.
     */
    public function exchange(): object
    {
        $self = $this;
        return new class ($self) {
            private Moipayway $client;

            public function __construct(Moipayway $client)
            {
                $this->client = $client;
            }

            public function fiatToFiat(): FiatToFiatService
            {
                return $this->client->exchangeFiatToFiat();
            }

            public function fiatToCrypto(): FiatToCryptoService
            {
                return $this->client->exchangeFiatToCrypto();
            }

            public function cryptoToFiat(): CryptoToFiatService
            {
                return $this->client->exchangeCryptoToFiat();
            }

            public function cryptoToCrypto(): CryptoToCryptoService
            {
                return $this->client->exchangeCryptoToCrypto();
            }
        };
    }

    // ── Static Webhook Utility ────────────────────────────────────

    /**
     * Static access to webhook verification utilities.
     */
    public static function webhooks(): Webhook
    {
        return new Webhook();
    }

    // ── Internal Lazy Initializers (used by group accessors) ──────

    /** @internal */
    public function merchantProduct(): MerchantProductService
    {
        return $this->merchantProductService ??= new MerchantProductService($this->httpClient);
    }

    /** @internal */
    public function merchantSubscription(): MerchantSubscriptionService
    {
        return $this->merchantSubscriptionService ??= new MerchantSubscriptionService($this->httpClient);
    }

    /** @internal */
    public function merchantSettings(): MerchantSettingsService
    {
        return $this->merchantSettingsService ??= new MerchantSettingsService($this->httpClient);
    }

    /** @internal */
    public function merchantTeam(): MerchantTeamService
    {
        return $this->merchantTeamService ??= new MerchantTeamService($this->httpClient);
    }

    /** @internal */
    public function merchantPermission(): MerchantPermissionService
    {
        return $this->merchantPermissionService ??= new MerchantPermissionService($this->httpClient);
    }

    /** @internal */
    public function verificationNigeria(): VerificationNigeriaService
    {
        return $this->verificationNigeriaService ??= new VerificationNigeriaService($this->httpClient);
    }

    /** @internal */
    public function verificationGeneral(): VerificationGeneralService
    {
        return $this->verificationGeneralService ??= new VerificationGeneralService($this->httpClient);
    }

    /** @internal */
    public function verificationBiometric(): VerificationBiometricService
    {
        return $this->verificationBiometricService ??= new VerificationBiometricService($this->httpClient);
    }

    /** @internal */
    public function omnichainWallet(): OmniChainWalletService
    {
        return $this->omnichainWalletService ??= new OmniChainWalletService($this->httpClient);
    }

    /** @internal */
    public function omnichainErc20(): Erc20Service
    {
        return $this->erc20Service ??= new Erc20Service($this->httpClient);
    }

    /** @internal */
    public function omnichainErc721(): Erc721Service
    {
        return $this->erc721Service ??= new Erc721Service($this->httpClient);
    }

    /** @internal */
    public function omnichainErc1155(): Erc1155Service
    {
        return $this->erc1155Service ??= new Erc1155Service($this->httpClient);
    }

    /** @internal */
    public function omnichainStorage(): OmniChainStorageService
    {
        return $this->omnichainStorageService ??= new OmniChainStorageService($this->httpClient);
    }

    /** @internal */
    public function walletCore(): WalletCoreService
    {
        return $this->walletCoreService ??= new WalletCoreService($this->httpClient);
    }

    /** @internal */
    public function walletBank(): WalletBankService
    {
        return $this->walletBankService ??= new WalletBankService($this->httpClient);
    }

    /** @internal */
    public function walletMobileMoney(): WalletMobileMoneyService
    {
        return $this->walletMobileMoneyService ??= new WalletMobileMoneyService($this->httpClient);
    }

    /** @internal */
    public function walletVirtualAccount(): WalletVirtualAccountService
    {
        return $this->walletVirtualAccountService ??= new WalletVirtualAccountService($this->httpClient);
    }

    /** @internal */
    public function walletWalletAddress(): WalletAddressService
    {
        return $this->walletAddressService ??= new WalletAddressService($this->httpClient);
    }

    /** @internal */
    public function walletMpwt(): MpwtService
    {
        return $this->mpwtService ??= new MpwtService($this->httpClient);
    }

    /** @internal */
    public function collectionManager(): CollectionManagerService
    {
        return $this->collectionManagerService ??= new CollectionManagerService($this->httpClient);
    }

    /** @internal */
    public function collectionMethod(): CollectionMethodService
    {
        return $this->collectionMethodService ??= new CollectionMethodService($this->httpClient);
    }

    /** @internal */
    public function transferDirect(): TransferDirectService
    {
        return $this->transferDirectService ??= new TransferDirectService($this->httpClient);
    }

    /** @internal */
    public function transferCross(): TransferCrossService
    {
        return $this->transferCrossService ??= new TransferCrossService($this->httpClient);
    }

    /** @internal */
    public function exchangeFiatToFiat(): FiatToFiatService
    {
        return $this->fiatToFiatService ??= new FiatToFiatService($this->httpClient);
    }

    /** @internal */
    public function exchangeFiatToCrypto(): FiatToCryptoService
    {
        return $this->fiatToCryptoService ??= new FiatToCryptoService($this->httpClient);
    }

    /** @internal */
    public function exchangeCryptoToFiat(): CryptoToFiatService
    {
        return $this->cryptoToFiatService ??= new CryptoToFiatService($this->httpClient);
    }

    /** @internal */
    public function exchangeCryptoToCrypto(): CryptoToCryptoService
    {
        return $this->cryptoToCryptoService ??= new CryptoToCryptoService($this->httpClient);
    }
}
