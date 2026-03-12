<?php

declare(strict_types=1);

namespace StollStack\Feature\ApiKeys\Actions;

use StollStack\Feature\ApiKeys\Models\ApiKey;

class DeleteApiKeyAction
{
    public function execute(ApiKey $apiKey): bool
    {
        return $apiKey->delete();
    }
}
