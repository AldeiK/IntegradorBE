<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class ActivityEvent extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'activity_events';

    protected $fillable = [
        'event_type',
        'status',
        'level_code',
        'activity_index',
        'activity_title',
        'user_id',
        'is_correct',
        'selected_answer',
        'expected_answer',
        'created_at',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'created_at' => 'datetime',
    ];
}