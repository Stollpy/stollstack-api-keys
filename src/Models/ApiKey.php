<?php

declare(strict_types=1);

namespace StollStack\Feature\ApiKeys\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use StollStack\Feature\Teams\Concerns\WithTeam;

/**
 * @property int $id
 * @property int|null $team_id
 * @property string $name
 * @property string $key
 * @property string|null $description
 * @property array<string>|null $abilities
 * @property bool $is_active
 * @property \Carbon\Carbon|null $last_used_at
 * @property \Carbon\Carbon|null $expires_at
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class ApiKey extends Model
{
    use WithTeam;

    protected $fillable = [
        'team_id',
        'name',
        'key',
        'description',
        'abilities',
        'is_active',
        'last_used_at',
        'expires_at',
    ];

    protected $hidden = [
        'key',
    ];

    protected function casts(): array
    {
        return [
            'abilities' => 'array',
            'is_active' => 'boolean',
            'last_used_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public static function generateKey(): string
    {
        return Str::random(config('stollstack-api-keys.key_length', 64));
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array{model: static, plainKey: string}
     */
    public static function createWithKey(array $attributes): array
    {
        $plainKey = self::generateKey();
        $attributes['key'] = hash(config('stollstack-api-keys.hash_algorithm', 'sha256'), $plainKey);

        $model = static::create($attributes);

        return [
            'model' => $model,
            'plainKey' => $plainKey,
        ];
    }

    public static function findByKey(string $plainKey): ?static
    {
        $hashedKey = hash(config('stollstack-api-keys.hash_algorithm', 'sha256'), $plainKey);

        return static::where('key', $hashedKey)
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->first();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeNotExpired($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('expires_at')
                ->orWhere('expires_at', '>', now());
        });
    }

    public function hasAbility(string $ability): bool
    {
        if ($this->abilities === null) {
            return true;
        }

        return in_array($ability, $this->abilities, true)
            || in_array('*', $this->abilities, true);
    }

    public function recordUsage(): void
    {
        $this->update(['last_used_at' => now()]);
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }
}
