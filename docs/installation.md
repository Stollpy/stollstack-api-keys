# Installation

## Prerequisites

The API Keys feature depends on `stollstack/teams`. Install and configure it first. See the [Teams documentation](../../teams/docs/installation.md).

## Install the Package

```bash
composer require stollstack/api-keys
```

The service provider is auto-discovered.

## Publish Configuration

```bash
php artisan vendor:publish --tag=stollstack-api-keys-config
```

This publishes `config/stollstack-api-keys.php`.

## Publish & Run Migrations

```bash
php artisan vendor:publish --tag=stollstack-api-keys-migrations
php artisan migrate
```

This creates the `api_keys` table with columns: `id`, `team_id`, `name`, `key`, `description`, `abilities`, `is_active`, `last_used_at`, `expires_at`, timestamps.

> Migrations run automatically without publishing. Publish only if you need to customize them.

## Activate the Feature

In your `AppServiceProvider`, activate **after** `TeamsFeature`:

```php
use StollStack\Feature\Teams\TeamsFeature;
use StollStack\Feature\ApiKeys\ApiKeysFeature;

public function boot(): void
{
    app(TeamsFeature::class)->activate();
    app(ApiKeysFeature::class)->activate(); // Must come after Teams
}
```

`ApiKeysFeature` declares `TeamsFeature` as a dependency. Activating it before Teams throws a `FeatureDependencyException`.

## Optional: Menu Integration

Install `stollstack/menu` to have the API Keys feature automatically register an "API Keys" menu item in the `system` section (visible to `administrator` and `developer` roles):

```bash
composer require stollstack/menu
```
