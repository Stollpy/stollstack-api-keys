<?php

declare(strict_types=1);

namespace StollStack\Feature\ApiKeys\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use StollStack\Feature\ApiKeys\Models\ApiKey;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiKey
{
    public function handle(Request $request, Closure $next, ?string $ability = null): Response
    {
        $apiKey = $this->extractApiKey($request);

        if (! $apiKey) {
            return response()->json([
                'error' => 'Unauthorized',
                'message' => 'API key is required. Provide it via X-API-Key header or api_key query parameter.',
            ], 401);
        }

        $key = ApiKey::findByKey($apiKey);

        if (! $key) {
            return response()->json([
                'error' => 'Unauthorized',
                'message' => 'Invalid or expired API key.',
            ], 401);
        }

        if ($ability && ! $key->hasAbility($ability)) {
            return response()->json([
                'error' => 'Forbidden',
                'message' => "This API key does not have the '{$ability}' ability.",
            ], 403);
        }

        $key->recordUsage();

        $request->attributes->set('api_key', $key);

        return $next($request);
    }

    protected function extractApiKey(Request $request): ?string
    {
        $apiKey = $request->header('X-API-Key');

        if ($apiKey) {
            return $apiKey;
        }

        $authorization = $request->header('Authorization');
        if ($authorization && str_starts_with($authorization, 'Bearer ')) {
            return substr($authorization, 7);
        }

        return $request->query('api_key');
    }
}
