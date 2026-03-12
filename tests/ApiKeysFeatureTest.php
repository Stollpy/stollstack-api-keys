<?php

declare(strict_types=1);

namespace StollStack\Feature\ApiKeys\Tests;

use PHPUnit\Framework\Attributes\Test;
use StollStack\Feature\ApiKeys\ApiKeysFeature;
use StollStack\Feature\Exceptions\FeatureDependencyException;
use StollStack\Feature\Teams\TeamsFeature;

class ApiKeysFeatureTest extends TestCase
{
    #[Test]
    public function name_returns_api_keys(): void
    {
        $feature = $this->app->make(ApiKeysFeature::class);

        $this->assertSame('api-keys', $feature->name());
    }

    #[Test]
    public function dependencies_includes_teams_feature(): void
    {
        $feature = $this->app->make(ApiKeysFeature::class);

        $this->assertContains(TeamsFeature::class, $feature->dependencies());
    }

    #[Test]
    public function activation_fails_without_teams_feature_activated(): void
    {
        $this->expectException(FeatureDependencyException::class);

        $feature = $this->app->make(ApiKeysFeature::class);
        $feature->activate();
    }

    #[Test]
    public function activation_succeeds_with_teams_feature_activated(): void
    {
        $this->activateTeamsFeature();

        $feature = $this->app->make(ApiKeysFeature::class);
        $feature->activate();

        $this->assertTrue($feature->isActivated());
    }
}
