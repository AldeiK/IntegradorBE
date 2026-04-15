<?php

namespace App\Console\Commands;

use App\Models\Activity;
use App\Models\ActivityEvent;
use App\Models\Level;
use Illuminate\Console\Command;

class SyncMongoDBUpdates extends Command
{
    protected $signature = 'sync:mongodb-updates';
    protected $description = 'Sincroniza datos existentes con la estructura actualizada de MongoDB';

    public function handle(): int
    {
        $this->info('Iniciando sincronización de datos en MongoDB...');

        // Actualizar estadísticas de Levels
        $this->info('Actualizando estadísticas de Levels...');

        foreach (Level::all() as $level) {
            $activities = Activity::where('level_id', (string) ($level->_id ?? $level->id))->get();

            $level->total_activities = $activities->count();
            $level->completed_activities = $activities
                ->where('status', 'completed')
                ->count();

            if (empty($level->created_at)) {
                $level->created_at = now();
            }

            $level->updated_at = now();
            $level->saveQuietly();
        }

        $this->info('✓ Levels sincronizados');

        // Actualizar ActivityEvents con status basado en event_type
        $this->info('Actualizando ActivityEvents...');

        ActivityEvent::all()->each(function ($event) {
            if (empty($event->status) && !empty($event->event_type)) {
                $event->status = $event->event_type;
            }

            if (empty($event->created_at)) {
                $event->created_at = now();
            }

            $event->updated_at = now();
            $event->saveQuietly();
        });

        $this->info('✓ ActivityEvents sincronizados');

        // Actualizar Activities con timestamps
        $this->info('Actualizando timestamps de Activities...');

        Activity::all()->each(function ($activity) {
            if (empty($activity->created_at)) {
                $activity->created_at = now();
            }

            $activity->updated_at = now();
            $activity->saveQuietly();
        });

        $this->info('✓ Activities sincronizadas');
        $this->info('✓ Sincronización completada exitosamente');

        return Command::SUCCESS;
    }
}