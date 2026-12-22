<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\User\Resource as UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class AuthController extends Controller
{
    #[OA\Post(
        path: '/api/login',
        summary: 'Авторизация',
        tags: ['Auth'],
        security: [],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'admin@fieldflow.local'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'password'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Успешный вход (token + user)'),
            new OA\Response(response: 401, description: 'Неверный email или пароль'),
            new OA\Response(response: 403, description: 'Пользователь заблокирован'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
        ]
    )]
    public function login(LoginRequest $request, AuthService $auth): JsonResponse
    {
        $user = $auth->attemptLogin($request->email, $request->password);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => new UserResource($user),
        ]);
    }

    #[OA\Post(
        path: '/api/logout',
        summary: 'Выход из системы (удаление текущего токена)',
        tags: ['Auth'],
        responses: [
            new OA\Response(response: 200, description: 'Токен удален'),
            new OA\Response(response: 401, description: 'Пользователь заблокирован'),
        ]
    )]
    public function logout(Request $request): Response
    {
        $request->user()->currentAccessToken()->delete();

        return response()
            ->noContent();
    }

    #[OA\Post(
        path: '/api/me',
        summary: 'Получить текущего пользователя',
        tags: ['Auth'],
        responses: [
            new OA\Response(response: 200, description: 'Успешный выход'),
            new OA\Response(response: 401, description: 'Пользователь не авторизован'),
        ]
    )]
    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }
}
