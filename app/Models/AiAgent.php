<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiAgent extends Model
{
    protected $fillable = [
        'name',
        'description',
        'system_prompt',
        'model',
        'is_active',
    ];
}
