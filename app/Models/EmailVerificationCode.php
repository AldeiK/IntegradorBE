<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class EmailVerificationCode extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'email_verification_codes';

    protected $fillable = [
        'email',
        'code_hash',
        'expires_at',
        'attempts',
        'used_at',
        'created_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
        'created_at' => 'datetime',
    ];
}