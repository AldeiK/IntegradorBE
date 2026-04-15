<?php

namespace App\Http\Controllers\Api;

use App\Events\ChatMessageSent;
use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'message' => 'No autenticado',
            ], 401);
        }

        if ($user->role === 'admin') {
            $messages = ChatMessage::orderBy('created_at', 'asc')->get();
        } else {
            $messages = ChatMessage::where(function ($query) use ($user) {
                $query->where('sender_id', (string) $user->getKey())
                    ->orWhere('receiver_id', (string) $user->getKey());
            })->orderBy('created_at', 'asc')->get();
        }

        return response()->json($messages);
    }

    public function send(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'message' => 'No autenticado',
            ], 401);
        }

        $data = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'receiver_id' => ['nullable', 'string'],
        ]);

        if ($user->role === 'admin') {
            $receiverId = $data['receiver_id'] ?? null;

            if (! $receiverId) {
                return response()->json([
                    'message' => 'Debes seleccionar a qué usuario responder.',
                ], 422);
            }

            $receiver = User::find($receiverId);

            if (! $receiver) {
                return response()->json([
                    'message' => 'Usuario destinatario no encontrado.',
                ], 404);
            }
        } else {
            $receiver = User::where('role', 'admin')->first();

            if (! $receiver) {
                return response()->json([
                    'message' => 'No hay administrador disponible.',
                ], 422);
            }
        }

        $chatMessage = ChatMessage::create([
            'sender_id' => (string) $user->getKey(),
            'sender_name' => $user->name,
            'sender_role' => $user->role,
            'receiver_id' => (string) $receiver->getKey(),
            'receiver_name' => $receiver->name,
            'receiver_role' => $receiver->role,
            'message' => trim($data['message']),
            'created_at' => now(),
            'read_at' => null,
        ]);

        $payload = [
            'id' => (string) $chatMessage->getKey(),
            'sender_id' => $chatMessage->sender_id,
            'sender_name' => $chatMessage->sender_name,
            'sender_role' => $chatMessage->sender_role,
            'receiver_id' => $chatMessage->receiver_id,
            'receiver_name' => $chatMessage->receiver_name,
            'receiver_role' => $chatMessage->receiver_role,
            'message' => $chatMessage->message,
            'created_at' => optional($chatMessage->created_at)->toIso8601String(),
        ];

        ChatMessageSent::dispatch($payload);

        return response()->json([
            'message' => 'Mensaje enviado correctamente',
            'chat' => $payload,
        ], 201);
    }
}