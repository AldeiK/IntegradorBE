<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Actualizar colección activities con nuevos campos
        $activities = DB::connection('mongodb')
            ->collection('activities')
            ->raw(function ($collection) {
                $collection->updateMany(
                    [],
                    [
                        '$set' => [
                            'status' => 'pending',
                        ],
                    ],
                    ['upsert' => false]
                );
            });

        // Actualizar colección levels con contadores
        $levels = DB::connection('mongodb')
            ->collection('levels')
            ->raw(function ($collection) {
                $collection->updateMany(
                    [],
                    [
                        '$set' => [
                            'total_activities' => 0,
                            'completed_activities' => 0,
                        ],
                    ],
                    ['upsert' => false]
                );
            });

        // Actualizar colección activity_events con campos adicionales
        $events = DB::connection('mongodb')
            ->collection('activity_events')
            ->raw(function ($collection) {
                $collection->updateMany(
                    [],
                    [
                        '$set' => [
                            'status' => function_exists('DB') ? DB::raw('$event_type') : 'unknown',
                            'metadata' => new stdClass(),
                        ],
                    ],
                    ['upsert' => false]
                );
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $activities = DB::connection('mongodb')
            ->collection('activities')
            ->raw(function ($collection) {
                $collection->updateMany(
                    [],
                    [
                        '$unset' => [
                            'status' => '',
                            'started_at' => '',
                            'completed_at' => '',
                        ],
                    ]
                );
            });

        $levels = DB::connection('mongodb')
            ->collection('levels')
            ->raw(function ($collection) {
                $collection->updateMany(
                    [],
                    [
                        '$unset' => [
                            'total_activities' => '',
                            'completed_activities' => '',
                        ],
                    ]
                );
            });

        $events = DB::connection('mongodb')
            ->collection('activity_events')
            ->raw(function ($collection) {
                $collection->updateMany(
                    [],
                    [
                        '$unset' => [
                            'status' => '',
                            'user_id' => '',
                            'metadata' => '',
                        ],
                    ]
                );
            });
    }
};
