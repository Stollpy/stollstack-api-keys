<?php

declare(strict_types=1);

namespace StollStack\Feature\ApiKeys\Tests;

use Carbon\Carbon;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Test;
use StollStack\Feature\ApiKeys\Http\Middleware\AuthenticateApiKey;
use StollStack\Feature\ApiKeys\Models\ApiKey;
use StollStack\Feature\ApiKeys\Tests\Models\User;
use StollStack\Feature\Teams\Models\Team;

class AuthenticateApiKeyTest extends TestCase
{
    private Team $team;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::create([
            'name' => 'Test',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $this->team = Team::create([
            'name' => 'Test Team',
            'user_id' => $user->id,
        ]);

        Route::get('/api/test', fn () => response()->json(['ok' => true]))
            ->middleware(AuthenticateApiKey::class);
    }

    #[Test]
    public function rejects_request_without_api_key(): void
    {
        $response = $this->getJson('/api/test');

        $response->assertStatus(401);
        $response->assertJsonFragment(['error' => 'Unauthorized']);
    }

    #[Test]
    public function rejects_inactive_key(): void
    {
        $result = ApiKey::createWithKey([
            'name' => 'Inactive Key',
            'team_id' => $this->team->id,
            'is_active' => false,
        ]);

        $response = $this->getJson('/api/test', [
            'X-API-Key' => $result['plainKey'],
        ]);

        $response->assertStatus(401);
    }

    #[Test]
    public function rejects_expired_key(): void
    {
        $result = ApiKey::createWithKey([
            'name' => 'Expired Key',
            'team_id' => $this->team->id,
            'expires_at' => Carbon::yesterday(),
        ]);

        $response = $this->getJson('/api/test', [
            'X-API-Key' => $result['plainKey'],
        ]);

        $response->assertStatus(401);
    }

    #[Test]
    public function accepts_valid_key(): void
    {
        $result = ApiKey::createWithKey([
            'name' => 'Valid Key',
            'team_id' => $this->team->id,
        ]);

        $response = $this->getJson('/api/test', [
            'X-API-Key' => $result['plainKey'],
        ]);

        $response->assertOk();
        $response->assertJsonFragment(['ok' => true]);
    }

    #[Test]
    public function records_usage_on_valid_request(): void
    {
        $result = ApiKey::createWithKey([
            'name' => 'Usage Key',
            'team_id' => $this->team->id,
        ]);

        $this->assertNull($result['model']->fresh()->last_used_at);

        $this->getJson('/api/test', [
            'X-API-Key' => $result['plainKey'],
        ]);

        $this->assertNotNull($result['model']->fresh()->last_used_at);
    }
}
