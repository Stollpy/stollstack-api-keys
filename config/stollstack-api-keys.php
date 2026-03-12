<?php

declare(strict_types=1);

use StollStack\Feature\ApiKeys\Models\ApiKey;

return [

    'key_length' => 64,

    'hash_algorithm' => 'sha256',

    'model' => ApiKey::class,

];
