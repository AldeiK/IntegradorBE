<?php

namespace App\Console\Commands;

use App\Models\BackupRecord;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ExportMongoBackup extends Command
{
    protected $signature = 'mongo:backup {type=total} {--collections=} {--user_id=}';
    protected $description = 'Exporta colecciones de MongoDB a JSON dentro de storage/app/backups';

    public function handle(): int
    {
        try {
            $type = $this->argument('type');

            $collections = $this->option('collections')
                ? array_filter(array_map('trim', explode(',', (string) $this->option('collections'))))
                : [
                    'users',
                    'levels',
                    'courses',
                    'tasks',
                    'submissions',
                    'comments',
                    'activity_events',
                    'backup_records',
                    'password_reset_codes',
                    'api_tokens',
                ];

            $timestamp = now()->format('Ymd_His');
            $folder = "backups/{$type}_{$timestamp}";

            $mongo = DB::connection('mongodb')->getMongoDB();

            foreach ($collections as $collectionName) {
                $cursor = $mongo->selectCollection($collectionName)->find([], [
                    'typeMap' => [
                        'root' => 'array',
                        'document' => 'array',
                        'array' => 'array',
                    ],
                ]);

                $docs = iterator_to_array($cursor, false);

                Storage::disk('local')->put(
                    "{$folder}/{$collectionName}.json",
                    json_encode($docs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                );
            }

            BackupRecord::create([
                'type' => $type,
                'collections' => array_values($collections),
                'file_path' => $folder,
                'file_name' => basename($folder),
                'created_by' => $this->option('user_id'),
                'status' => 'completed',
                'meta' => [
                    'generated_at' => now()->toIso8601String(),
                    'collections_count' => count($collections),
                ],
                'created_at' => now(),
            ]);

            $this->info("Respaldo generado en storage/app/{$folder}");

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error('Error al generar respaldo: ' . $e->getMessage());
            report($e);

            return self::FAILURE;
        }
    }
}