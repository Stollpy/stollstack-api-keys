<?php

declare(strict_types=1);

namespace StollStack\Feature\ApiKeys;

use Illuminate\Support\Facades\Route;
use StollStack\Feature\ApiKeys\Http\Middleware\AuthenticateApiKey;
use StollStack\Feature\Concerns\HasConfigurableMiddleware;
use StollStack\Feature\Feature;
use StollStack\Feature\Teams\TeamsFeature;

class ApiKeysFeature extends Feature
{
    use HasConfigurableMiddleware;

    public function name(): string
    {
        return 'api-keys';
    }

    public function dependencies(): array
    {
        return [TeamsFeature::class];
    }

    public function middlewareAliases(): array
    {
        return [
            'api.key' => AuthenticateApiKey::class,
        ];
    }

    public function menuItems(string $menu): array
    {
        if ($menu !== 'system') {
            return [];
        }

        if (! class_exists(\StollStack\Feature\Menu\Components\MenuItem::class)) {
            return [];
        }

        return [
            \StollStack\Feature\Menu\Components\MenuItem::make(
                label: 'API Keys',
                icon: 'key',
                href: '/api-keys',
                role: 'administrator,developer',
            ),
        ];
    }

    protected static function defaultMiddleware(): array
    {
        return ['auth', 'verified', '2fa', 'team.selected'];
    }

    protected function registerRoutes(): void
    {
        Route::middleware('web')->group(__DIR__.'/../routes/web.php');
    }
}
