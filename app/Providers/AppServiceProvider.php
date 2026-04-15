<?php

namespace App\Providers;

use App\Models\Activity;
use App\Models\ActivityEvent;
use App\Models\Level;
use App\Observers\ActivityEventObserver;
use App\Observers\ActivityObserver;
use App\Observers\LevelObserver;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Level::observe(LevelObserver::class);
        Activity::observe(ActivityObserver::class);
        ActivityEvent::observe(ActivityEventObserver::class);

        $db = DB::connection('mongodb')->getDatabase();
        $db->selectCollection('users')->createIndex(['email' => 1], ['unique' => true]);
        $db->selectCollection('users')->createIndex(['username' => 1], ['unique' => true, 'sparse' => true]);
        $db->selectCollection('api_tokens')->createIndex(['token_hash' => 1], ['unique' => true]);
        $db->selectCollection('api_tokens')->createIndex(['user_id' => 1, 'expires_at' => 1]);
        $db->selectCollection('password_reset_codes')->createIndex(['email' => 1], ['unique' => true]);
        $db->selectCollection('levels')->createIndex(['code' => 1], ['unique' => true]);
        $db->selectCollection('courses')->createIndex(['codigo_acceso' => 1], ['unique' => true]);
        $db->selectCollection('tasks')->createIndex(['curso_id' => 1, 'fecha_entrega' => 1]);
        $db->selectCollection('submissions')->createIndex(['tarea_id' => 1, 'estudiante_id' => 1]);
        $db->selectCollection('comments')->createIndex(['tarea_id' => 1, 'entrega_id' => 1, 'fecha' => -1]);
        $db->selectCollection('activity_events')->createIndex(['user_id' => 1, 'created_at' => -1]);
        $db->selectCollection('backup_records')->createIndex(['created_at' => -1]);
    }
}
