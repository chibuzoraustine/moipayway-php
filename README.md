# MoiPayWay PHP SDK

Official PHP SDK for the MoiPayWay payment platform — payments, wallets, transfers, exchanges, verification, and Web3 services.

## Requirements

- PHP 8.1+
- `ext-json`
- `ext-openssl`

## Installation

```bash
composer require moipayway/moipayway
```

## Quick Start

```php
use Moipayway\Moipayway;

// Initialize with a public key
$client = new Moipayway([
    'publicKey' => 'pk_live_...',
]);

// Authenticate (OTP flow)
$client->authentication()->initiate([
    'email' => 'merchant@example.com',
    'type'  => 'merchant',
]);

$client->authentication()->connect([
    'email' => 'merchant@example.com',
    'code'  => '123456', // OTP from email
]);
// Token is automatically stored after connect()

// Set the secret key received after authentication
$client->setSecretKey('sk_live_...');

// Now use authenticated endpoints
$wallets = $client->wallet()->core()->details();
```

## Usage Examples

### Wallet Operations

```php
// Create a wallet
$wallet = $client->wallet()->core()->create([
    'code' => 'NGN',
]);

// Get wallet details
$details = $client->wallet()->core()->details([
    'wallet_id' => 'wal_...',
]);

// Generate a virtual account
$va = $client->wallet()->virtualAccount()->generate([
    'wallet_id'  => 'wal_...',
    'currency'   => 'NGN',
    'institution_code' => 'BANK_CODE',
]);
```

### Collection (Payments)

```php
// Initiate a collection
$order = $client->collection()->manager()->initiate([
    'wallet_id' => 'wal_...',
    'amount'    => '5000',
    'currency'  => 'NGN',
    'meta'      => [
        'customer_email' => 'customer@example.com',
    ],
]);

// Create a payment method
$method = $client->collection()->method()->create([
    'order_reference_code' => $order['data']['order_reference_code'],
    'payment_method'       => 'card',
]);
```

### Transfers

```php
// Calculate transfer fees
$calc = $client->transfer()->direct()->calculator([
    'wallet_id'            => 'wal_...',
    'transfer_recipient_id' => 'trr_...',
    'amount'               => '10000',
]);

// Initiate a direct transfer
$transfer = $client->transfer()->direct()->initiate([
    'wallet_id'            => 'wal_...',
    'transfer_recipient_id' => 'trr_...',
    'amount'               => '10000',
    'narration'            => 'Salary payment',
]);
```

### Exchange

```php
// Fiat-to-fiat exchange
$exchange = $client->exchange()->fiatToFiat()->initiate([
    'source_wallet_id'      => 'wal_ngn_...',
    'destination_wallet_id' => 'wal_usd_...',
    'amount'                => '50000',
]);
```

### Verification (KYC)

```php
// BVN verification (Nigeria)
$bvn = $client->verification()->nigeria()->bvnInitiate([
    'bvn' => '12345678901',
]);
```

### OmniChain (Web3)

```php
// Create a blockchain wallet
$web3 = $client->omnichain()->wallet()->create([
    'network' => 'polygon',
]);

// Deploy ERC-20 token
$token = $client->omnichain()->erc20()->deploy([
    'name'    => 'MyToken',
    'symbol'  => 'MTK',
    'network' => 'polygon',
]);
```

### Webhook Verification

```php
use Moipayway\Moipayway;
use Moipayway\Utils\Webhook;

// Static access — no client instance needed
$isValid = Webhook::verifySignature(
    $rawBody,
    $_SERVER['HTTP_X_WEBHOOK_SIGNATURE'],
    'your_webhook_secret'
);

if ($isValid) {
    $event = Webhook::parseEvent($rawBody);
    // Process the event
}
```

### Pagination

```php
use Moipayway\Utils\Pagination;

// Auto-paginate through all transactions
foreach (Pagination::paginate(fn($page) => $client->transactions()->list(['page' => (string)$page])) as $txn) {
    echo $txn['reference'] . "\n";
}

// Or collect all at once
$allTransactions = Pagination::collectAll(
    fn($page) => $client->transactions()->list(['page' => (string)$page])
);
```

## Configuration

```php
$client = new Moipayway([
    'secretKey'      => 'sk_...',       // optional at init
    'publicKey'      => 'pk_...',       // optional at init (one required)
    'baseUrl'        => 'https://dev.moipayway.co/api/',  // sandbox
    'timeout'        => 30000,          // ms
    'connectTimeout' => 10000,          // ms
    'retry'          => [
        'maxRetries'   => 3,
        'baseDelay'    => 1000,         // ms
        'maxDelay'     => 30000,        // ms
        'jitterFactor' => 0.5,
    ],
    'logger'         => $myLoggerInstance,
]);

// Runtime updates
$client->setSecretKey('sk_new_...');
$client->setPublicKey('pk_new_...');
$client->setBaseUrl('https://api.moipayway.com/api/');
```

## Error Handling

```php
use Moipayway\Errors\MoipaywayError;
use Moipayway\Errors\AuthenticationError;
use Moipayway\Errors\ValidationError;
use Moipayway\Errors\RateLimitError;
use Moipayway\Errors\NetworkError;

try {
    $result = $client->wallet()->core()->create(['code' => 'NGN']);
} catch (ValidationError $e) {
    echo "Validation failed: {$e->getMessage()}\n";
    print_r($e->fields); // per-field errors
} catch (AuthenticationError $e) {
    echo "Auth failed: {$e->getMessage()}\n";
} catch (RateLimitError $e) {
    echo "Rate limited. Retry after: {$e->retryAfter}s\n";
} catch (NetworkError $e) {
    echo "Network error (timeout={$e->isTimeout}): {$e->getMessage()}\n";
} catch (MoipaywayError $e) {
    echo "API error [{$e->responseCode}]: {$e->getMessage()}\n";
}
```

## Service Reference

| Accessor | Service | Endpoints |
|----------|---------|-----------|
| `authentication()` | Auth | 3 |
| `misc()` | Misc | 8 |
| `user()` | User | 3 |
| `merchant()->product()` | Product | 2 |
| `merchant()->subscription()` | Subscription | 5 |
| `merchant()->settings()` | Settings | 2 |
| `merchant()->team()` | Team | 5 |
| `merchant()->permission()` | Permission | 4 |
| `verification()->nigeria()` | NG Verification | 18 |
| `verification()->general()` | General Verification | 10 |
| `verification()->biometric()` | Biometric | 2 |
| `omnichain()->wallet()` | Chain Wallet | 11 |
| `omnichain()->erc20()` | ERC-20 | 7 |
| `omnichain()->erc721()` | ERC-721 | 7 |
| `omnichain()->erc1155()` | ERC-1155 | 7 |
| `omnichain()->storage()` | IPFS Storage | 2 |
| `wallet()->core()` | Wallet | 3 |
| `wallet()->bank()` | Bank Channel | 9 |
| `wallet()->mobileMoney()` | Mobile Money | 6 |
| `wallet()->virtualAccount()` | Virtual Account | 5 |
| `wallet()->walletAddress()` | Crypto Address | 2 |
| `wallet()->mpwt()` | MPWt | 3 |
| `collection()->manager()` | Collection | 5 |
| `collection()->method()` | Payment Methods | 13 |
| `transfer()->direct()` | Direct Transfer | 8 |
| `transfer()->cross()` | Cross Transfer | 4 |
| `exchange()->fiatToFiat()` | Fiat↔Fiat | 3 |
| `exchange()->fiatToCrypto()` | Fiat→Crypto | 3 |
| `exchange()->cryptoToFiat()` | Crypto→Fiat | 3 |
| `exchange()->cryptoToCrypto()` | Crypto↔Crypto | 4 |
| `transactions()` | Transactions | 1 |
| `stimulation()` | Sandbox Tests | 4 |

## License

MIT
