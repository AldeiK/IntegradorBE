<?php

namespace App\Observers;

use App\Models\Activity;
use App\Models\Level;

class ActivityObserver
{
    public function created(Activity $activity): void
    {
        // Actualizar el nivel cuando se crea una actividad
        $this->updateLevelStats($activity);
    }

    public function updated(Activity $activity): void
    {
        // Si el estado cambió a completado, actualizar timestamps
        if ($activity->isDirty('status') && $activity->status === 'completed') {
            $activity->completed_at = now();
            $activity->saveQuietly();
        }

        $this->updateLevelStats($activity);
    }

    public function saving(Activity $activity): void
    {
        // Si es la primera vez que se marca como inicio, registrar el timestamp
        if ($activity->isDirty('status') && $activity->status === 'started' && !$activity->started_at) {
            $activity->started_at = now();
        }
    }

    protected function updateLevelStats(Activity $activity): void
    {
        if (!$activity->level_id) {
            return;
        }

        $level = Level::find($activity->level_id);
        if (!$level) {
            return;
        }

        // Actualizar estadísticas del nivel
        $level->total_activities = $level->activities()->count();
        $level->completed_activities = $level->activities()
            ->where('status', 'completed')
            ->count();

        $level->saveQuietly();
    }
}
