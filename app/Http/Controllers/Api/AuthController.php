<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Resources\User\Resource as UserResource;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class AuthController extends Controller
{
    public function login(LoginRequest $request, AuthService $auth): JsonResponse
    {
		$user = $auth->attemptLogin($request->email, $request->password);
		
		$token = $user->createToken('auth_token')->plainTextToken;
		
		return response()->json([
			'token' => $token, 
			'user' => new UserResource($user),
		]);
    }

    public function logout(Request $request): Response
    {
        $request->user()->currentAccessToken()->delete();
		
		return response()
			->noContent();
    }

    public function me(Request $request): UserResource
    {
		return new UserResource($request->user());
    }
}
