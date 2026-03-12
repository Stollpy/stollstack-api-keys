---
name: stollstack-api-keys
description: Explains the StollStack API Keys package, ApiKey model, AuthenticateApiKey middleware, key generation, and abilities system. Use when modifying API key management, authentication, or editing files in stollstack/api-keys.
---

# StollStack API Keys

## Package location
`etc/lib/stollstack/api-keys/` — Namespace: `StollStack\Feature\ApiKeys\`

## Dependencies
Requires `stollstack/teams` (declared in `dependencies()`). Activation fails with `FeatureDependencyException` if Teams not activated first.

## Key classes

| Class | Role |
|-------|------|
| `ApiKeysFeature` | Feature class. Depends on TeamsFeature. Registers `api.key` middleware |
| `Models\ApiKey` | Uses `WithTeam`. Hashed key storage, abilities, expiration |
| `Http\Middleware\AuthenticateApiKey` | Resolves key from header/bearer/query, validates, records usage |
| `Http\Controllers\ApiKeyController` | CRUD with Inertia responses |
| `Actions\StoreApiKeyAction` | Validates + creates via `ApiKey::createWithKey()` |
| `Actions\UpdateApiKeyAction` | Validates + updates |
| `Actions\DeleteApiKeyAction` | Deletes |

## ApiKey model API

```php
ApiKey::generateKey();                    // Random string (config key_length)
ApiKey::createWithKey([...]);             // Returns ['model' => ..., 'plainKey' => '...']
ApiKey::findByKey($plainKey);             // Finds by hashed key, active + not expired
$key->hasAbility('read');                 // Checks abilities array ('*' = wildcard)
$key->recordUsage();                      // Updates last_used_at
$key->isExpired();                        // Checks expires_at
ApiKey::query()->active()->notExpired();  // Scopes
```

## AuthenticateApiKey middleware

Resolution order: `X-API-Key` header > `Authorization: Bearer` (non-JWT) > `api_key` query param.

Usage in routes:
```php
Route::middleware('api.key')->group(...);          // Any valid key
Route::middleware('api.key:read')->group(...);     // Key must have 'read' ability
```

Rejects with 401 (invalid/inactive/expired) or 403 (missing ability).

## Routes

```
GET    /api-keys               (list for current team)
GET    /api-keys/create
POST   /api-keys               (returns plain key once)
GET    /api-keys/{apiKey}/edit  (+ resource.team)
PUT    /api-keys/{apiKey}       (+ resource.team)
DELETE /api-keys/{apiKey}       (+ resource.team)
```

## Config: `config/stollstack-api-keys.php`

```php
'key_length' => 64,
'hash_algorithm' => 'sha256',
'model' => ApiKey::class,
```

## Modifying

- **Custom key generation**: override `generateKey()` in a subclass, set in config `model`
- **Add custom abilities**: the system is array-based, no enum required. Just pass strings
- **Custom auth middleware**: extend `AuthenticateApiKey`, override `resolveKey()` or `handle()`
- **Team-scoped queries**: `ApiKey::query()->forCurrentTeam()->active()`
