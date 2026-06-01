<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Support\Auth\ApiTokenCookieFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        if (! Auth::attempt($request->only('email', 'password'))) {
            throw ValidationException::withMessages([
                'email' => ['Credenciais inválidas.'],
            ]);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->tokens()->where('name', 'api')->delete();

        $token = $user->createToken('api')->plainTextToken;

        return UserResource::make($user->load(['trainer', 'student']))
            ->response()
            ->withCookie(ApiTokenCookieFactory::make($token));
    }

    public function me(Request $request): UserResource
    {
        return UserResource::make(
            $request->user()->load(['trainer', 'student'])
        );
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()?->currentAccessToken();

        if ($token instanceof \Laravel\Sanctum\PersonalAccessToken) {
            $token->delete();
        }

        return response()
            ->json(['message' => 'Sessão encerrada.'])
            ->withCookie(ApiTokenCookieFactory::forget());
    }
}
