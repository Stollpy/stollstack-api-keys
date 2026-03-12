# StollStack API Keys

Team-scoped API key management for Laravel. Create, rotate, and authenticate API keys with abilities and expiration. Depends on `stollstack/teams`.

## Requirements

- PHP 8.2+
- Laravel 11+ or 12+
- `stollstack/feature` ^1.0
- `stollstack/teams` ^1.0

## Installation

```bash
composer require stollstack/api-keys
```

## Quick Start

```php
use StollStack\Feature\ApiKeys\Models\ApiKey;

// Create a key
$result = ApiKey::createWithKey([
    'team_id' => $team->id,
    'name' => 'Production',
    'abilities' => ['read', 'write'],
]);

$plainKey = $result['plainKey']; // Show once, never stored

// Authenticate via middleware
Route::middleware('api.key:read')->get('/api/data', DataController::class);
```

## Documentation

- [Installation](docs/installation.md)
- [Configuration](docs/configuration.md)
- [Usage](docs/usage.md)

## License

MIT
