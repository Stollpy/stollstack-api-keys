<?php

declare(strict_types=1);

namespace StollStack\Feature\ApiKeys\Tests;

use Carbon\Carbon;
use PHPUnit\Framework\Attributes\Test;
use StollStack\Feature\ApiKeys\Models\ApiKey;
use StollStack\Feature\ApiKeys\Tests\Models\User;
use StollStack\Feature\Teams\Models\Team;

class ApiKeyModelTest extends TestCase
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
    }

    #[Test]
    public function generate_key_returns_string_of_configured_length(): void
    {
        $key = ApiKey::generateKey();

        $this->assertIsString($key);
        $this->assertSame(64, strlen($key));
    }

    #[Test]
    public function create_with_key_hashes_the_key(): void
    {
        $result = ApiKey::createWithKey([
            'name' => 'Test Key',
            'team_id' => $this->team->id,
        ]);

        $this->assertArrayHasKey('model', $result);
        $this->assertArrayHasKey('plainKey', $result);

        $hashedKey = hash('sha256', $result['plainKey']);
        $this->assertSame($hashedKey, $result['model']->key);
    }

    #[Test]
    public function find_by_key_finds_by_plain_key(): void
    {
        $result = ApiKey::createWithKey([
            'name' => 'Test Key',
            'team_id' => $this->team->id,
        ]);

        $found = ApiKey::findByKey($result['plainKey']);

        $this->assertNotNull($found);
        $this->assertSame($result['model']->id, $found->id);
    }

    #[Test]
    public function find_by_key_returns_null_for_invalid_key(): void
    {
        $this->assertNull(ApiKey::findByKey('invalid-key'));
    }

    #[Test]
    public function has_ability_with_wildcard(): void
    {
        $key = ApiKey::create([
            'name' => 'Wildcard Key',
            'team_id' => $this->team->id,
            'key' => hash('sha256', 'test'),
            'abilities' => ['*'],
        ]);

        $this->assertTrue($key->hasAbility('anything'));
    }

    #[Test]
    public function has_ability_with_specific_abilities(): void
    {
        $key = ApiKey::create([
            'name' => 'Limited Key',
            'team_id' => $this->team->id,
            'key' => hash('sha256', 'test'),
            'abilities' => ['read', 'write'],
        ]);

        $this->assertTrue($key->hasAbility('read'));
        $this->assertTrue($key->hasAbility('write'));
        $this->assertFalse($key->hasAbility('delete'));
    }

    #[Test]
    public function has_ability_with_null_abilities_returns_true(): void
    {
        $key = ApiKey::create([
            'name' => 'Full Key',
            'team_id' => $this->team->id,
            'key' => hash('sha256', 'test'),
            'abilities' => null,
        ]);

        $this->assertTrue($key->hasAbility('anything'));
    }

    #[Test]
    public function is_expired_with_past_date(): void
    {
        $key = ApiKey::create([
            'name' => 'Expired Key',
            'team_id' => $this->team->id,
            'key' => hash('sha256', 'expired'),
            'expires_at' => Carbon::yesterday(),
        ]);

        $this->assertTrue($key->isExpired());
    }

    #[Test]
    public function is_expired_with_future_date(): void
    {
        $key = ApiKey::create([
            'name' => 'Valid Key',
            'team_id' => $this->team->id,
            'key' => hash('sha256', 'valid'),
            'expires_at' => Carbon::tomorrow(),
        ]);

        $this->assertFalse($key->isExpired());
    }

    #[Test]
    public function is_expired_with_null_date(): void
    {
        $key = ApiKey::create([
            'name' => 'No Expiry Key',
            'team_id' => $this->team->id,
            'key' => hash('sha256', 'noexpiry'),
            'expires_at' => null,
        ]);

        $this->assertFalse($key->isExpired());
    }

    #[Test]
    public function scope_active(): void
    {
        ApiKey::create([
            'name' => 'Active',
            'team_id' => $this->team->id,
            'key' => hash('sha256', 'active'),
            'is_active' => true,
        ]);

        ApiKey::create([
            'name' => 'Inactive',
            'team_id' => $this->team->id,
            'key' => hash('sha256', 'inactive'),
            'is_active' => false,
        ]);

        $this->assertSame(1, ApiKey::active()->count());
    }

    #[Test]
    public function scope_not_expired(): void
    {
        ApiKey::create([
            'name' => 'Valid',
            'team_id' => $this->team->id,
            'key' => hash('sha256', 'valid-scope'),
            'expires_at' => Carbon::tomorrow(),
        ]);

        ApiKey::create([
            'name' => 'Expired',
            'team_id' => $this->team->id,
            'key' => hash('sha256', 'expired-scope'),
            'expires_at' => Carbon::yesterday(),
        ]);

        ApiKey::create([
            'name' => 'No Expiry',
            'team_id' => $this->team->id,
            'key' => hash('sha256', 'null-scope'),
            'expires_at' => null,
        ]);

        $this->assertSame(2, ApiKey::notExpired()->count());
    }
}
