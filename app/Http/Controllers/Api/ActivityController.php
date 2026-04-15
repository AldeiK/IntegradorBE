<?php

namespace App\Http\Controllers\Api;

use App\Events\ActivityCompleted;
use App\Events\ActivityStarted;
use App\Http\Controllers\Controller;
use App\Models\ActivityEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function start(Request $request): JsonResponse
    {
        $data = $request->validate([
            'level_code' => ['required', 'string', 'max:20'],
            'activity_index' => ['required', 'integer', 'min:1'],
            'activity_title' => ['required', 'string', 'max:255'],
            'event_type' => ['nullable', 'string', 'max:50'],
        ]);

        $user = $request->user();

        $activityEvent = ActivityEvent::create([
            'level_code' => $data['level_code'],
            'activity_index' => $data['activity_index'],
            'activity_title' => $data['activity_title'],
            'event_type' => 'started',
            'status' => 'started',
            'user_id' => $user ? (string) $user->getKey() : null,
            'created_at' => now(),
        ]);

        ActivityStarted::dispatch([
            'level_code' => $data['level_code'],
            'activity_index' => $data['activity_index'],
            'activity_title' => $data['activity_title'],
            'event_type' => 'started',
            'user_id' => $user ? (string) $user->getKey() : null,
        ]);

        return response()->json([
            'message' => 'Actividad iniciada',
            'event' => $activityEvent,
        ], 201);
    }

    public function complete(Request $request): JsonResponse
    {
        $data = $request->validate([
            'level_code' => ['required', 'string', 'max:20'],
            'activity_index' => ['required', 'integer', 'min:1'],
            'activity_title' => ['required', 'string', 'max:255'],
            'event_type' => ['nullable', 'string', 'max:50'],
            'is_correct' => ['nullable', 'boolean'],
            'selected_answer' => ['nullable', 'string', 'max:255'],
            'expected_answer' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();
        $status = !empty($data['is_correct']) ? 'completed' : 'failed';
        $eventType = !empty($data['is_correct']) ? 'completed' : 'failed';

        $activityEvent = ActivityEvent::create([
            'level_code' => $data['level_code'],
            'activity_index' => $data['activity_index'],
            'activity_title' => $data['activity_title'],
            'event_type' => $eventType,
            'status' => $status,
            'is_correct' => $data['is_correct'] ?? null,
            'selected_answer' => $data['selected_answer'] ?? null,
            'expected_answer' => $data['expected_answer'] ?? null,
            'user_id' => $user ? (string) $user->getKey() : null,
            'created_at' => now(),
        ]);

        ActivityCompleted::dispatch([
            'level_code' => $data['level_code'],
            'activity_index' => $data['activity_index'],
            'activity_title' => $data['activity_title'],
            'event_type' => $eventType,
            'status' => $status,
            'is_correct' => $data['is_correct'] ?? null,
            'selected_answer' => $data['selected_answer'] ?? null,
            'expected_answer' => $data['expected_answer'] ?? null,
            'user_id' => $user ? (string) $user->getKey() : null,
        ]);

        return response()->json([
            'message' => $status === 'completed'
                ? 'Actividad completada'
                : 'Actividad registrada como incorrecta',
            'event' => $activityEvent,
        ], 201);
    }
}