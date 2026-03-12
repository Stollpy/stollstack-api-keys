<?php

declare(strict_types=1);

namespace StollStack\Feature\ApiKeys\Tests\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use StollStack\Feature\Teams\Concerns\InteractsWithTeams;
use StollStack\Feature\Teams\Contracts\HasTeams;

class User extends Authenticatable implements HasTeams
{
    use InteractsWithTeams;

    protected $fillable = [
        'name',
        'email',
        'password',
        'current_team_id',
    ];
}
