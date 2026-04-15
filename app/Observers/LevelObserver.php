<?php

namespace App\Observers;

use App\Models\Level;

class LevelObserver
{
    public function saving(Level $level): void
    {
        // Ensure total_activities is set
        if (!$level->total_activities) {
            $level->total_activities = $level->activities()->count();
        }

        // Ensure completed_activities is set
        if (!$level->completed_activities) {
            $level->completed_activities = $level->activities()
                ->where('status', 'completed')
                ->count();
        }
    }
}
