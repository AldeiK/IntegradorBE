<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class BackupRecord extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'backup_records';

    protected $fillable = [
        'type',
        'collections',
        'file_path',
        'file_name',
        'created_by',
        'status',
        'meta',
        'created_at',
    ];

    protected $casts = [
        'collections' => 'array',
        'meta' => 'array',
        'created_at' => 'datetime',
    ];
}