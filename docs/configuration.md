# Configuration

After publishing, the config lives at `config/stollstack-api-keys.php`.

## Key Length

```php
'key_length' => 64,
```

The number of random characters generated for each API key (before hashing). Higher values increase entropy.

## Hash Algorithm

```php
'hash_algorithm' => 'sha256',
```

The algorithm used to hash API keys before storing them. The plain-text key is shown once at creation and never stored. Only the hash is persisted.

Supported values: any algorithm accepted by PHP's `hash()` function (`sha256`, `sha512`, etc.).

## Model

```php
'model' => StollStack\Feature\ApiKeys\Models\ApiKey::class,
```

Override to use a custom API key model:

```php
'model' => App\Models\ApiKey::class,
```

Your custom model should extend the package model.

## Customizing Middleware

The `ApiKeysFeature` uses `HasConfigurableMiddleware`. The default stack is:

```php
['auth', 'verified', '2fa', 'team.selected']
```

Customize in your `AppServiceProvider::register()`:

```php
use StollStack\Feature\ApiKeys\ApiKeysFeature;

ApiKeysFeature::withoutMiddleware('2fa');
ApiKeysFeature::addMiddleware('throttle:60,1');
```

This only affects the web management routes, not the `api.key` authentication middleware.
