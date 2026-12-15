<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreRequest;
use App\Http\Requests\User\UpdateRequest;
use App\Http\Resources\User\Resource as UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $this->authorizeAdmin();

        return UserResource::collection(User::paginate(15));
    }

    public function store(StoreRequest $request): JsonResponse
    {
        $this->authorizeAdmin();

        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        return (new UserResource($user))
            ->response()
            ->setStatusCode(201);
    }

    public function show(User $user): UserResource
    {
        $this->authorizeAdmin();

        return new UserResource($user);
    }

    public function update(UpdateRequest $request, User $user): UserResource
    {
        $this->authorizeAdmin();

        $data = $request->validated();

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return new UserResource($user);
    }

    public function destroy(User $user): JsonResponse
    {
        $this->authorizeAdmin();

        if (auth()->id() === $user->id) {
            return response()->json(['message' => 'Нельзя удалить самого себя.'], 403);
        }

        $user->delete();

        return response()->json(['message' => 'Пользователь удалён.']);
    }

    private function authorizeAdmin(): void
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Только администратор может управлять пользователями.');
        }
    }
}