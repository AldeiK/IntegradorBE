<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class ApiToken extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'api_tokens';

    protected $fillable = [
        'user_id',
        'name',
        'token_hash',
        'abilities',
        'last_used_at',
        'expires_at',
    ];

    protected $casts = [
        'abilities' => 'array',
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
    ];
}
