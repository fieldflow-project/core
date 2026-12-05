<?php 

declare(strict_type=-1);

namespace Database/Seeder;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем администратора
        User::create([
            'name' => 'Admin',
            'email' => 'admin@fieldflow.local',
            'password' => Hash::make('password'),
        ]);

        // Можно сразу добавить диспетчера и менеджера для тестов
        User::create([
            'name' => 'Dispatcher',
            'email' => 'dispatcher@fieldflow.local',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Manager',
            'email' => 'manager@fieldflow.local',
            'password' => Hash::make('password'),
        ]);
    }
}
