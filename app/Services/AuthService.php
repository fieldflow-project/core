<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AuthService
{
    public function attemptLogin(string $email, string $password): User
    {
        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            throw new HttpException(401, 'Неверный email или пароль.');
        }

        if (! $user->is_active) {
            throw new HttpException(403, 'Пользователь заблокирован.');
        }

        return $user;
    }
}
