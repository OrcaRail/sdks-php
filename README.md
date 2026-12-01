# OrcaRail PHP SDK

The official PHP 8.1+ client for the OrcaRail API. Tested on PHP 8.1–8.4.

```bash
composer require orcarail/orcarail-php
```

```php
use OrcaRail\OrcaRailClient;

$orcarail = new OrcaRailClient([
    'api_key' => 'pk_live_...',
    'api_secret' => 'sk_live_...',
]);

$intent = $orcarail->paymentIntents->create([
    'price_id' => 'price_...',
    'return_url' => 'https://example.com/return',
]);

echo $intent->id;
```

When the customer returns to your `return_url` (`?payment_intent=<id>`), complete
the intent from your backend. This is required: OrcaRail keeps a paid intent
`processing` until it is completed, and until then the payment is not final, is
never withdrawn and no `payment_intent.completed` webhook is sent. While the payment
is still unconfirmed it returns `processing`; call it again later.

```php
$intent = $orcarail->paymentIntents->complete($_GET['payment_intent']);
if ($intent->status === 'completed') {
    // fulfill the order
}
```

Services are exposed lazily as `paymentIntents`, `subscriptions`, `pay`,
`rates`, `products`, and `prices`. API responses are `OrcaRailObject` values
that support both property and array access.

Every payment intent and its `latest_transaction` say how the payment settles
(read-only):

```php
use OrcaRail\Enum\SettlementType;

// tryFrom: a settlement type added later reads as null instead of throwing.
$type = SettlementType::tryFrom($intent->settlement->type);
if ($intent->non_custodial) {
    // EvmReceiver, EvmHub, BtcXpub or SolanaDirect: OrcaRail holds no key for the address
    echo $intent->settlement->address, ' ', $intent->settlement->tx_hash ?? 'not settled yet';
}

// A Solana payment straight to the merchant is paid with Solana Pay only:
// show a QR of the transaction request, never the reference as an address.
if ($type === SettlementType::SolanaDirect && isset($intent->solana_pay)) {
    $qr = 'solana:' . rawurlencode($intent->solana_pay->transaction_request_url);
}
```

Webhook events must be constructed from the unmodified request body:

```php
$event = \OrcaRail\Webhook::constructEvent(
    file_get_contents('php://input'),
    $_SERVER['HTTP_X_WEBHOOK_SIGNATURE'] ?? '',
    'sk_live_...',
);
```

## Live vs sandbox

Sandbox organizations (created with **Go to sandbox** in the dashboard) are testnet-only and issue `ak_test_` / `sk_test_` keys. Live organizations use `ak_live_` / `sk_live_`.

```php
// Sandbox only: complete a payment without a wallet (fires the usual webhooks)
$orcarail->paymentIntents->simulate($intent->id);

// Webhook events carry livemode: never fulfill real orders from sandbox events
if ($event->livemode === false) {
    // test event from a sandbox organization
}
```

## Documentation

- [PHP SDK guide](https://docs.orcarail.com/docs/integration/php-sdk/)
- [PHP SDK API reference](https://docs.orcarail.com/docs/integration/php-sdk-api-reference/)

## Development

```bash
composer install
composer test
composer analyse
composer cs-check
```
