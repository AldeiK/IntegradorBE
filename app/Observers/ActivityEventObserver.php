<?php

namespace App\Observers;

use App\Models\ActivityEvent;

class ActivityEventObserver
{
    public function created(ActivityEvent $activityEvent): void
    {
        // Cuando se crea un evento, el timestamp se actualiza automáticamente
        // Aquí puedes agregar lógica adicional
    }

    public function updated(ActivityEvent $activityEvent): void
    {
        // Se ejecuta cuando se actualiza un ActivityEvent
    }

    public function saving(ActivityEvent $activityEvent): void
    {
        // Se ejecuta antes de guardar (crear o actualizar)
        // Asegura que status sea válido
        if (!in_array($activityEvent->status, ['started', 'completed', 'failed', null])) {
            $activityEvent->status = $activityEvent->event_type ?? 'started';
        }
    }
}
