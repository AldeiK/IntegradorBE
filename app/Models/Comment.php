<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Comment extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'comments';

    protected $fillable = [
        'cuerpo',
        'fecha',
        'usuario_id',
        'tarea_id',
        'entrega_id',
    ];

    protected $casts = [
        'fecha' => 'datetime',
    ];
}
