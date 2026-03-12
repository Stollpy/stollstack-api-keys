# Usage

## Creating API Keys

### Via Action

```php
use StollStack\Feature\ApiKeys\Actions\StoreApiKeyAction;

$action = app(StoreApiKeyAction::class);
$result = $action->execute($team, [
    'name' => 'CI/CD Pipeline',
    'description' => 'Used by GitHub Actions',
    'abilities' => ['deploy', 'read'],
    'expires_at' => '2025-12-31',
]);

$apiKey = $result['model'];       // ApiKey model instance
$plainKey = $result['plainKey'];  // Show to user ONCE
```

The plain-text key is only available at creation. It's hashed before storage and cannot be recovered.

### Via Model

```php
use StollStack\Feature\ApiKeys\Models\ApiKey;

$result = ApiKey::createWithKey([
    'team_id' => $team->id,
    'name' => 'Read-only',
    'abilities' => ['read'],
    'is_active' => true,
]);
```

### Via Web Routes

The package registers CRUD routes automatically:

| Method | URI | Name |
|---|---|---|
| GET | `/api-keys` | `api-keys.index` |
| GET | `/api-keys/create` | `api-keys.create` |
| POST | `/api-keys` | `api-keys.store` |
| GET | `/api-keys/{apiKey}/edit` | `api-keys.edit` |
| PUT | `/api-keys/{apiKey}` | `api-keys.update` |
| DELETE | `/api-keys/{apiKey}` | `api-keys.destroy` |

Edit, update, and destroy routes include the `resource.team` middleware to ensure the key belongs to the current team.

## Authenticating Requests with API Keys

### The `api.key` Middleware

Apply it to API routes:

```php
// Any valid key
Route::middleware('api.key')->get('/api/data', DataController::class);

// Key must have a specific ability
Route::middleware('api.key:deploy')->post('/api/deploy', DeployController::class);
```

### How Keys Are Extracted

The middleware checks (in order):

1. `X-API-Key` header
2. `Authorization: Bearer {key}` header
3. `api_key` query parameter

### Example Request

```bash
# Via header
curl -H "X-API-Key: your-plain-key" https://app.example.com/api/data

# Via Bearer token
curl -H "Authorization: Bearer your-plain-key" https://app.example.com/api/data

# Via query parameter
curl https://app.example.com/api/data?api_key=your-plain-key
```

### Accessing the Key in Controllers

After middleware validation, the `ApiKey` model is available on the request:

```php
public function index(Request $request)
{
    $apiKey = $request->attributes->get('api_key');
    $team = $apiKey->team;

    return Data::forTeam($team)->get();
}
```

### Error Responses

| Status | When |
|---|---|
| 401 | No key provided, or key is invalid/expired. |
| 403 | Key is valid but lacks the required ability. |

## Abilities

Abilities are stored as a JSON array on the key:

```php
$result = ApiKey::createWithKey([
    'team_id' => $team->id,
    'name' => 'Full Access',
    'abilities' => ['*'],  // Wildcard — all abilities
]);
```

Check abilities programmatically:

```php
$apiKey->hasAbility('read');    // true
$apiKey->hasAbility('delete');  // depends on the key's abilities
```

Rules:
- `null` abilities = unrestricted (all abilities granted)
- `['*']` = wildcard, all abilities granted
- `['read', 'write']` = only those specific abilities

## Expiration

Keys can have an optional expiration date:

```php
ApiKey::createWithKey([
    'team_id' => $team->id,
    'name' => 'Temporary',
    'abilities' => ['read'],
    'expires_at' => now()->addDays(30),
]);
```

Expired keys are automatically rejected by `findByKey()` and the middleware.

Check expiration:

```php
$apiKey->isExpired(); // bool
```

## Updating Keys

### Via Action

```php
use StollStack\Feature\ApiKeys\Actions\UpdateApiKeyAction;

$action = app(UpdateApiKeyAction::class);
$action->execute($apiKey, [
    'name' => 'Updated Name',
    'description' => 'New description',
    'abilities' => ['read', 'write'],
    'is_active' => true,
    'expires_at' => '2026-06-30',
]);
```

### Deactivating a Key

```php
$apiKey->update(['is_active' => false]);
```

Inactive keys are rejected by the middleware.

## Deleting Keys

### Via Action

```php
use StollStack\Feature\ApiKeys\Actions\DeleteApiKeyAction;

app(DeleteApiKeyAction::class)->execute($apiKey);
```

## Query Scopes

```php
use StollStack\Feature\ApiKeys\Models\ApiKey;

// Only active keys
ApiKey::active()->get();

// Only non-expired keys
ApiKey::notExpired()->get();

// Keys for a specific team
ApiKey::forTeam($team)->get();

// Keys for the authenticated user's current team
ApiKey::forCurrentTeam()->get();

// Combine
ApiKey::forCurrentTeam()->active()->notExpired()->get();
```

## Usage Tracking

Each time a key is used via the middleware, `last_used_at` is updated:

```php
$apiKey->last_used_at; // Carbon instance or null
```

## Full Route Reference

| Method | URI | Name | Extra Middleware |
|---|---|---|---|
| GET | `/api-keys` | `api-keys.index` | — |
| GET | `/api-keys/create` | `api-keys.create` | — |
| POST | `/api-keys` | `api-keys.store` | — |
| GET | `/api-keys/{apiKey}/edit` | `api-keys.edit` | `resource.team` |
| PUT | `/api-keys/{apiKey}` | `api-keys.update` | `resource.team` |
| DELETE | `/api-keys/{apiKey}` | `api-keys.destroy` | `resource.team` |

All routes use the configurable middleware stack (default: `auth`, `verified`, `2fa`, `team.selected`).
