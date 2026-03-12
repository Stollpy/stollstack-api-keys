<?php

declare(strict_types=1);

namespace StollStack\Feature\ApiKeys\Actions;

use Illuminate\Support\Facades\Validator;
use StollStack\Feature\ApiKeys\Models\ApiKey;

class StoreApiKeyAction
{
    /**
     * @param  object  $team
     * @param  array<string, mixed>  $data
     * @return array{model: ApiKey, plainKey: string}
     */
    public function execute(object $team, array $data): array
    {
        $validated = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'abilities' => ['required', 'array', 'min:1'],
            'abilities.*' => ['string'],
            'expires_at' => ['nullable', 'date', 'after:today'],
        ])->validate();

        return ApiKey::createWithKey([
            'team_id' => $team->id,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'abilities' => $validated['abilities'],
            'is_active' => true,
            'expires_at' => $validated['expires_at'] ?? null,
        ]);
    }
}
