<?php

declare(strict_types=1);

namespace StollStack\Feature\ApiKeys;

use Illuminate\Support\ServiceProvider;

class ApiKeysServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/stollstack-api-keys.php', 'stollstack-api-keys');

        $this->app->singleton(ApiKeysFeature::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/stollstack-api-keys.php' => config_path('stollstack-api-keys.php'),
            ], 'stollstack-api-keys-config');

            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'stollstack-api-keys-migrations');

            $this->publishes([
                __DIR__.'/../skills/' => base_path(config('stollstack.skills_path', '.cursor/skills')),
            ], 'stollstack-skills');
        }
    }
}
