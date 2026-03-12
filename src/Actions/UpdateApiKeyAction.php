<?php

declare(strict_types=1);

namespace StollStack\Feature\ApiKeys\Actions;

use Illuminate\Support\Facades\Validator;
use StollStack\Feature\ApiKeys\Models\ApiKey;

class UpdateApiKeyAction
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(ApiKey $apiKey, array $data): ApiKey
    {
        $validated = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'abilities' => ['required', 'array', 'min:1'],
            'abilities.*' => ['string'],
            'is_active' => ['required', 'boolean'],
            'expires_at' => ['nullable', 'date'],
        ])->validate();

        $apiKey->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'abilities' => $validated['abilities'],
            'is_active' => $validated['is_active'],
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        return $apiKey->fresh();
    }
}
