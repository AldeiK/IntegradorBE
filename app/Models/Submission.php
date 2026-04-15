<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Submission extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'submissions';

    protected $fillable = [
        'fecha_entrega',
        'archivo',
        'texto_entregado',
        'calificacion',
        'retroalimentacion',
        'tarea_id',
        'estudiante_id',
    ];

    protected $casts = [
        'fecha_entrega' => 'datetime',
        'calificacion' => 'integer',
    ];
}
