<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class PasswordResetCode extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'password_reset_codes';

    protected $fillable = [
        'email',
        'code_hash',
        'expires_at',
        'used_at',
        'attempts',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
        'attempts' => 'integer',
    ];
}
