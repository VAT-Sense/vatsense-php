# VAT Sense PHP SDK

The official PHP library for the [VAT Sense](https://vatsense.com) REST API. Validate VAT/EORI numbers, look up VAT/GST rates, calculate prices, convert currencies, and generate VAT-compliant invoices.

## Installation

<!-- x-release-please-start-version -->

```
composer require vatsense/vatsense-php
```

<!-- x-release-please-end -->

Requires PHP 8.1 or higher.

## Quick start

Create a client using your API key from the [VAT Sense dashboard](https://vatsense.com/dashboard). The API uses HTTP Basic Auth with `user` as the username and your API key as the password.

```php
<?php

use Vatsense\Client;

$client = new Client(
    username: 'user',
    password: 'your_api_key',
);
```

You can also set the `VAT_SENSE_USERNAME` and `VAT_SENSE_PASSWORD` environment variables and the client will pick them up automatically.

### Validate a VAT number

```php
$response = $client->validate->check(vatNumber: 'GB288305674');

if ($response->data->valid) {
    echo $response->data->company->companyName; // "BRITISH BROADCASTING CORPORATION"
    echo $response->data->company->companyAddress;
    echo $response->data->company->countryCode; // "GB"
}
```

VAT validation works for the UK, EU, Australia, Norway, Switzerland, South Africa, and Brazil.

### Validate an EORI number

```php
$response = $client->validate->check(eoriNumber: 'GB123456789000');

if ($response->data->valid) {
    echo $response->data->company->companyName;
}
```

EORI validation is available for UK and EU numbers only.

### Get a consultation number

If you need an official consultation number from VIES (EU) or HMRC (UK), provide your own VAT number as the requester:

```php
$response = $client->validate->check(
    vatNumber: 'FR12345678901',
    requesterVatNumber: 'FR98765432101',
);

echo $response->data->consultationNumber;
```

> **Note:** GB requester numbers only work for GB validations, and EU requester numbers only work for EU validations. Cross-region requests are not supported.

If you would rather have an answer than wait for a consultation number when VIES is down, pass `consultationOptional: true`. Where a national register can confirm the number, you get the answer with no `consultationNumber` instead of the `412`.

### Confirmation numbers

Answered checks can carry a `confirmationNumber`: VAT Sense's signed, dated record of the check. Your account's request defaults decide whether you get one; pass `confirmationNumber: true` (or `false`) to choose for one request. Look a record up later, free:

```php
$answer = $client->validate->check(vatNumber: 'DE100000016', confirmationNumber: true);

$record = $client->confirmations->retrieve($answer->data->confirmationNumber)->data;

echo $record->valid ? 'valid' : 'invalid', ' at ', $record->sourceAnsweredAt, PHP_EOL;
var_dump($record->intact); // true while the record still matches its signature
```

### Check many numbers at once (batches)

A batch checks a list of VAT numbers, as the dashboard's bulk validator does with a file. Batch calls are free and each number checked counts as one request. With a test key the batch is answered from the test numbers and costs nothing.

```php
$batch = $client->batches->create(
    numbers: ['GB288305674', 'FR12345678901'],
    reference: 'November customers',
    idempotencyKey: 'november-customers',
)->data;

// Poll, or take the batch.completed webhook instead.
while (!in_array($client->batches->retrieve($batch->id)->data->status, ['complete', 'paused', 'expired'], true)) {
    sleep(10);
}

$after = 0;
do {
    $page = $client->batches->results($batch->id, after: $after, limit: 1000)->data;
    foreach ($page->results as $row) {
        echo $row->vatNumber, ' ', $row->result, ' ', $row->companyName, PHP_EOL;
    }
    $after = $page->nextAfter;
} while ($page->hasMore);

$csv = $client->batches->resultsCsv($batch->id);
```

Pass `rows: [['vatNumber' => ..., 'companyName' => ..., 'postcode' => ...]]` instead of `numbers` for company matching. A batch can also be paused, continued, completed and, while a draft, deleted.

### Check a webhook's signature

Every webhook event carries a `VatSense-Signature` header. Check it against the raw request body with the endpoint's signing secret before trusting the event:

```php
use Vatsense\Webhooks\Webhook;
use Vatsense\Webhooks\WebhookSignatureException;

try {
    $event = Webhook::constructEvent(
        file_get_contents('php://input'),
        $_SERVER['HTTP_VATSENSE_SIGNATURE'] ?? null,
        'whsec_...',
    );
} catch (WebhookSignatureException $e) {
    http_response_code(400);
    exit;
}

if ('batch.completed' === $event['type']) {
    // ...
}
```

Events more than 5 minutes old are refused (change it with `tolerance:`). During the 24 hours after a secret is rolled, events signed with either secret are accepted.

### Find the VAT rate for a country

```php
$rate = $client->rates->find(countryCode: 'DE');

echo $rate->data->countryName;      // "Germany"
echo $rate->data->taxRate->rate;     // 19
echo $rate->data->taxRate->class;    // "standard"
```

### Find a rate for a specific product type

```php
$rate = $client->rates->find(countryCode: 'DE', type: 'ebooks');

echo $rate->data->taxRate->rate;  // 7
echo $rate->data->taxRate->class; // "reduced"
```

### Find a rate by IP address

Useful for determining the correct rate based on your customer's location:

```php
$rate = $client->rates->find(ipAddress: '185.86.151.11');

echo $rate->data->countryCode; // "GB"
echo $rate->data->taxRate->rate; // 20
```

### Calculate a VAT-inclusive price

```php
use Vatsense\Rates\RateCalculatePriceParams\TaxType;

$result = $client->rates->calculatePrice(
    price: '100.00',
    taxType: TaxType::EXCL,
    countryCode: 'FR',
);

echo $result->data->vatPrice->priceInclVat;  // Price including VAT
echo $result->data->vatPrice->priceExclVat;  // Price excluding VAT
echo $result->data->vatPrice->vatRate;       // VAT rate applied
echo $result->data->vatPrice->vat;           // VAT amount
```

### List all VAT rates

```php
$rates = $client->rates->list();

foreach ($rates->data as $rate) {
    echo $rate->countryCode . ': ' . $rate->countryName . PHP_EOL;
}

// Filter to EU countries only
$euRates = $client->rates->list(eu: true);
```

## Handling errors

When the API returns an error, the library throws a typed exception:

```php
<?php

use Vatsense\Core\Exceptions\APIConnectionException;
use Vatsense\Core\Exceptions\APIStatusException;
use Vatsense\Core\Exceptions\RateLimitException;

try {
    $response = $client->validate->check(vatNumber: 'GB288305674');
} catch (APIConnectionException $e) {
    // Network issue, could not reach the API
    echo $e->getMessage();
} catch (RateLimitException $e) {
    // 429: Too many requests (300/min general limit, 3/sec for UK validation)
    echo "Rate limited, try again shortly";
} catch (APIStatusException $e) {
    // Covers all other HTTP errors
    echo $e->getMessage();
}
```

A `412` error means the upstream validation service (VIES, HMRC, etc.) is temporarily unavailable. These requests do not count against your usage quota.

| Cause            | Error Type                     |
| ---------------- | ------------------------------ |
| HTTP 400         | `BadRequestException`          |
| HTTP 401         | `AuthenticationException`      |
| HTTP 404         | `NotFoundException`            |
| HTTP 409         | `ConflictException`            |
| HTTP 412         | `APIStatusException`           |
| HTTP 429         | `RateLimitException`           |
| HTTP >= 500      | `InternalServerException`      |
| Timeout          | `APITimeoutException`          |
| Network error    | `APIConnectionException`       |

## Retries

Failed requests are automatically retried up to 2 times with exponential backoff. This includes connection errors, timeouts, 429, and 5xx responses.

```php
// Disable retries
$client = new Client(
    username: 'user',
    password: 'your_api_key',
    requestOptions: ['maxRetries' => 0],
);

// Or configure per request
$response = $client->validate->check(
    vatNumber: 'GB288305674',
    requestOptions: ['maxRetries' => 5],
);
```

## Available services

| Service               | Description                                     |
| --------------------- | ----------------------------------------------- |
| `$client->validate`   | Validate VAT and EORI numbers                   |
| `$client->rates`      | VAT/GST rate lookups, price calculations         |
| `$client->countries`  | Country data and province lookups                |
| `$client->currency`   | Exchange rates and currency conversion           |
| `$client->batches`    | Check many VAT numbers in one batch              |
| `$client->invoice`    | Create and manage VAT-compliant invoices         |
| `$client->usage`      | Check your API usage                             |

## Documentation

Full API documentation is available at [vatsense.com/documentation](https://vatsense.com/documentation).

## Versioning

This package follows [SemVer](https://semver.org/spec/v2.0.0.html) conventions. As the library is in initial development and has a major version of `0`, APIs may change at any time.

## Contributing

See [the contributing documentation](https://github.com/VAT-Sense/vatsense-php/tree/main/CONTRIBUTING.md).
