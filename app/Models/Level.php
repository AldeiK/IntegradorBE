<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Level extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'levels';

    protected $fillable = [
        'code',
        'title',
        'description',
        'lessons',
        'position',
        'total_activities',
        'completed_activities',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public $timestamps = true;

    public function activities()
    {
        return $this->hasMany(Activity::class, 'level_id');
    }
}
