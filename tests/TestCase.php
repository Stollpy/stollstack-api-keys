<?php

declare(strict_types=1);

namespace StollStack\Feature\ApiKeys\Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Orchestra\Testbench\TestCase as OrchestraTestCase;
use StollStack\Feature\ApiKeys\ApiKeysServiceProvider;
use StollStack\Feature\FeatureServiceProvider;
use StollStack\Feature\Teams\TeamsFeature;
use StollStack\Feature\Teams\TeamsServiceProvider;

abstract class TestCase extends OrchestraTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            FeatureServiceProvider::class,
            TeamsServiceProvider::class,
            ApiKeysServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);

        $app['config']->set('auth.providers.users.model', \StollStack\Feature\ApiKeys\Tests\Models\User::class);
        $app['config']->set('stollstack.role_checker', \StollStack\Feature\Auth\SpatieRoleChecker::class);
    }

    protected function defineDatabaseMigrations(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->timestamps();
        });

        $this->loadMigrationsFrom(__DIR__.'/../../teams/database/migrations');
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }

    protected function activateTeamsFeature(): void
    {
        $this->app->make(TeamsFeature::class)->activate();
    }
}
