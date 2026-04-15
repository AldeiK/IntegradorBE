<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetCodeMail;
use App\Models\ApiToken;
use App\Models\PasswordResetCode;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private function issueToken(User $user, string $name = 'web'): array
    {
        $plain = Str::random(64);
        $expiresAt = now()->addDays(7);

        ApiToken::create([
            'user_id' => (string) $user->getKey(),
            'name' => $name,
            'token_hash' => hash('sha256', $plain),
            'abilities' => ['*'],
            'last_used_at' => now(),
            'expires_at' => $expiresAt,
        ]);

        return [
            'plain' => $plain,
            'expires_at' => $expiresAt->toIso8601String(),
        ];
    }

    private function userPayload(User $user): array
    {
        return [
            'id' => (string) $user->getKey(),
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'username' => $user->username,
            'is_active' => (bool) ($user->is_active ?? true),
        ];
    }

    public function register(Request $request): JsonResponse
    {
        $data = $request->all();

        Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'username' => ['nullable', 'string', 'max:50'],
            'role' => ['nullable', 'in:student,teacher,admin'],
        ])->validate();

        $email = strtolower(trim($data['email']));
        $name = trim($data['name']);
        $username = !empty($data['username'])
            ? trim($data['username'])
            : Str::slug($name) . rand(100, 999);

        if (User::where('email', $email)->exists()) {
            return response()->json([
                'message' => 'El correo ya está registrado'
            ], 422);
        }

        if (User::where('username', $username)->exists()) {
            return response()->json([
                'message' => 'El nombre de usuario ya está registrado'
            ], 422);
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($data['password']),
            'username' => $username,
            'role' => $data['role'] ?? 'student',
            'is_active' => true,
        ]);

        $token = $this->issueToken($user, 'register');

        return response()->json([
            'message' => 'Usuario registrado correctamente',
            'token' => $token['plain'],
            'expires_at' => $token['expires_at'],
            'user' => $this->userPayload($user),
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->all();

        Validator::make($data, [
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ])->validate();

        $email = strtolower(trim($data['email']));
        $password = $data['password'];

        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            return response()->json([
                'message' => 'Credenciales inválidas'
            ], 401);
        }

        if (isset($user->is_active) && $user->is_active === false) {
            return response()->json([
                'message' => 'Usuario inactivo'
            ], 403);
        }

        $token = $this->issueToken($user, 'login');

        return response()->json([
            'message' => 'Inicio de sesión correcto',
            'token' => $token['plain'],
            'expires_at' => $token['expires_at'],
            'user' => $this->userPayload($user),
        ]);
    }

    public function me(Request $request): JsonResponse
{
    $user = $request->user();

    if (! $user) {
        return response()->json([
            'message' => 'No autenticado'
        ], 401);
    }

    return response()->json([
        'user' => $this->userPayload($user)
    ]);
}
    public function forgotPassword(Request $request): JsonResponse
    {
        $data = $request->all();

        Validator::make($data, [
            'email' => ['required', 'string', 'email'],
        ])->validate();

        $email = strtolower(trim($data['email']));
        $user = User::where('email', $email)->first();

        if (! $user) {
            return response()->json([
                'message' => 'Si el correo existe, se envió un código de recuperación'
            ]);
        }

        $code = (string) random_int(100000, 999999);

        PasswordResetCode::where('email', $email)->delete();

        PasswordResetCode::create([
            'email' => $email,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(10),
            'attempts' => 0,
            'used_at' => null,
        ]);

        Mail::to($email)->send(new PasswordResetCodeMail($code, $user->name));

        return response()->json([
            'message' => 'Se envió un código de recuperación de 6 dígitos al correo'
        ]);
    }

    public function verifyResetCode(Request $request): JsonResponse
    {
        $data = $request->all();

        Validator::make($data, [
            'email' => ['required', 'string', 'email'],
            'code' => ['required', 'digits:6'],
        ])->validate();

        $email = strtolower(trim($data['email']));
        $code = trim($data['code']);

        $reset = PasswordResetCode::where('email', $email)->first();

        if (! $reset || now()->gt($reset->expires_at) || $reset->used_at) {
            return response()->json([
                'message' => 'Código inválido o expirado'
            ], 422);
        }

        $reset->increment('attempts');

        if (! Hash::check($code, $reset->code_hash)) {
            return response()->json([
                'message' => 'Código inválido o expirado'
            ], 422);
        }

        return response()->json([
            'message' => 'Código válido'
        ]);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $data = $request->all();

        Validator::make($data, [
            'email' => ['required', 'string', 'email'],
            'code' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ])->validate();

        $email = strtolower(trim($data['email']));
        $code = trim($data['code']);

        $reset = PasswordResetCode::where('email', $email)->first();

        if (! $reset || now()->gt($reset->expires_at) || $reset->used_at || ! Hash::check($code, $reset->code_hash)) {
            return response()->json([
                'message' => 'Código inválido o expirado'
            ], 422);
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            return response()->json([
                'message' => 'Usuario no encontrado'
            ], 404);
        }

        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        $reset->update([
            'used_at' => now(),
        ]);

        ApiToken::where('user_id', (string) $user->getKey())->delete();

        return response()->json([
            'message' => 'Contraseña actualizada correctamente'
        ]);
    }
}