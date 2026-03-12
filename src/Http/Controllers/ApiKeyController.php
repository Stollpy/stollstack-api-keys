<?php

declare(strict_types=1);

namespace StollStack\Feature\ApiKeys\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Inertia\Inertia;
use Inertia\Response;
use StollStack\Feature\ApiKeys\Actions\DeleteApiKeyAction;
use StollStack\Feature\ApiKeys\Actions\StoreApiKeyAction;
use StollStack\Feature\ApiKeys\Actions\UpdateApiKeyAction;
use StollStack\Feature\ApiKeys\Models\ApiKey;

class ApiKeyController extends Controller
{
    public function index(): Response
    {
        $apiKeys = ApiKey::forCurrentTeam()
            ->orderByDesc('created_at')
            ->get();

        return Inertia::render('ApiKeys/Index', [
            'apiKeys' => $apiKeys->map(fn (ApiKey $key) => [
                'id' => $key->id,
                'name' => $key->name,
                'description' => $key->description,
                'abilities' => $key->abilities,
                'is_active' => $key->is_active,
                'last_used_at' => $key->last_used_at?->diffForHumans(),
                'expires_at' => $key->expires_at?->format('Y-m-d'),
                'is_expired' => $key->isExpired(),
                'created_at' => $key->created_at->format('Y-m-d H:i'),
            ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('ApiKeys/Create');
    }

    public function store(StoreApiKeyAction $action): RedirectResponse
    {
        $user = auth()->user();
        $result = $action->execute($user->currentTeam, request()->all());

        session()->flash('newApiKey', $result['plainKey']);

        return redirect()->route('api-keys.edit', ['apiKey' => $result['model']->id])
            ->with('success', 'API key created successfully. Copy the key now — it won\'t be shown again!');
    }

    public function edit(ApiKey $apiKey): Response
    {
        return Inertia::render('ApiKeys/Edit', [
            'apiKey' => [
                'id' => $apiKey->id,
                'name' => $apiKey->name,
                'description' => $apiKey->description,
                'abilities' => $apiKey->abilities ?? [],
                'is_active' => $apiKey->is_active,
                'expires_at' => $apiKey->expires_at?->format('Y-m-d'),
                'created_at' => $apiKey->created_at->format('Y-m-d H:i'),
                'last_used_at' => $apiKey->last_used_at?->diffForHumans(),
            ],
            'plainKey' => session('newApiKey'),
        ]);
    }

    public function update(ApiKey $apiKey, UpdateApiKeyAction $action): RedirectResponse
    {
        $action->execute($apiKey, request()->all());

        return redirect()->route('api-keys.index')
            ->with('success', 'API key updated successfully.');
    }

    public function destroy(ApiKey $apiKey, DeleteApiKeyAction $action): RedirectResponse
    {
        $action->execute($apiKey);

        return redirect()->route('api-keys.index')
            ->with('success', 'API key deleted successfully.');
    }
}
