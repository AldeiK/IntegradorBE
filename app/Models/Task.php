<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Task extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'tasks';

    protected $fillable = [
        'titulo',
        'descripcion',
        'fecha_publicacion',
        'fecha_entrega',
        'archivos_adjuntos',
        'curso_id',
    ];

    protected $casts = [
        'archivos_adjuntos' => 'array',
        'fecha_publicacion' => 'datetime',
        'fecha_entrega' => 'datetime',
    ];
}