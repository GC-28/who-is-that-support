<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TesterApplication extends Model
{
    protected $fillable = [
        'name',
        'email',
        'player_name',
        'platform',
        'experience',
        'reason',
        'status',
    ];
}
