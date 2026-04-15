<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Course extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'courses';

    protected $fillable = [
        'codigo_acceso',
        'titulo',
        'descripcion',
        'profesor_id',
        'students',
    ];

    protected $casts = [
        'students' => 'array',
    ];
}