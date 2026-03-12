<?php

declare(strict_types=1);

namespace StollStack\Feature\ApiKeys\Facades;

use Illuminate\Support\Facades\Facade;
use StollStack\Feature\ApiKeys\ApiKeysFeature;

class ApiKeys extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ApiKeysFeature::class;
    }
}
