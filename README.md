# venne-php

Official PHP SDK for the Venne API which provides real-time fraud intelligence.

## Install

```bash
composer require venne-app/venne-php
```

Requires PHP 8.4+.

## Signing in

```php
$venne = new \Venne\VenneApiClient([
    'client_id'     => 'your-client-id',
    'client_secret' => 'your-client-secret',
]);
```

The client fetches and caches its access token automatically, refreshing it 5 minutes before it expires.

## Examples

Requests and responses are plain objects with public properties.

### Accounts

```php
use Venne\OpenAPI\Model\CreateAccountRequest;

$request = new CreateAccountRequest();
$request->firstName = 'Jane';
$request->lastName = 'Doe';
$request->dateOfBirth = '1990-04-12';
$request->email = 'jane.doe@example.com';

$account = $venne->accounts->create($request);

echo $account->id; // acc_…
```

### Risk checks

```php
use Venne\OpenAPI\Model\CheckRiskRequest;

$request = new CheckRiskRequest();
$request->accountId = $account->id;

$check = $venne->risk->checks->create($request);

echo $check->recommendation; // CLEAR, REVIEW or REJECT
```

Retrieve, list or share a check:

```php
use Venne\OpenAPI\Model\ShareRiskCheckRequest;

$check = $venne->risk->checks->get($id);
$page  = $venne->risk->checks->list(['limit' => 20]);

$share = new ShareRiskCheckRequest();
$share->expiresIn = 300;
$link = $venne->risk->checks->share($id, $share);
```

### Verification sessions

```php
use Venne\OpenAPI\Model\CreateSessionRequest;

$request = new CreateSessionRequest();
$request->flowId = 'flow_…';
$request->email = 'jane.doe@example.com';

$session = $venne->verify->sessions->create($request);

echo $session->url; // send the person here
```

### Alerts

```php
$alerts = $venne->alerts->list();
$alert  = $venne->alerts->get($id);
```

### Postcodes

```php
$addresses = $venne->postcodes->get('SW1A 2AA');
```

## Errors

An error response from the API throws a `\Venne\OpenAPI\Exception\ApiException`. Each status has its own class, such as `\Venne\OpenAPI\Exception\NotFoundException`.

```php
use Venne\OpenAPI\Exception\ApiException;
use Venne\OpenAPI\Exception\NotFoundException;

try {
    $check = $venne->risk->checks->get($id);
} catch (NotFoundException $e) {
    // no risk check with that ID
} catch (ApiException $e) {
    echo $e->getMessage();
}
```

A client ID or secret key that isn't valid throws `\Venne\VenneApiError`, with the API's `statusCode`, message and `responseBody`.
