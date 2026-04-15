<?php

namespace App\Http\Controllers\Api;

use App\Events\BackupStarted;
use App\Http\Controllers\Controller;
use App\Models\BackupRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Throwable;

class AdminController extends Controller
{
    public function backupTotal(Request $request): JsonResponse
    {
        try {
            BackupStarted::dispatch('total');

            Artisan::call('mongo:backup', [
                'type' => 'total',
                '--user_id' => (string) $request->user()?->getKey(),
            ]);

            return response()->json([
                'message' => 'Respaldo total generado correctamente',
                'output' => Artisan::output(),
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Error al realizar respaldo total',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function backupPartial(Request $request): JsonResponse
    {
        $data = $request->validate([
            'collections' => ['required', 'array', 'min:1'],
            'collections.*' => ['string'],
        ]);

        try {
            BackupStarted::dispatch('partial');

            Artisan::call('mongo:backup', [
                'type' => 'partial',
                '--collections' => implode(',', $data['collections']),
                '--user_id' => (string) $request->user()?->getKey(),
            ]);

            return response()->json([
                'message' => 'Respaldo parcial generado correctamente',
                'output' => Artisan::output(),
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Error al realizar respaldo parcial',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function backups(): JsonResponse
    {
        try {
            return response()->json(
                BackupRecord::orderByDesc('_id')->limit(20)->get()
            );
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Error al obtener respaldos',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}