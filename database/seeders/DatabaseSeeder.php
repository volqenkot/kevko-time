<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
            ],
        );

        $terminal = User::query()->updateOrCreate(
            ['email' => 'max@example.com'],
            [
                'name' => 'Max Mustermann',
                'password' => Hash::make('password'),
                'role' => UserRole::Employee,
            ],
        );

        Employee::query()->updateOrCreate(
            ['user_id' => $terminal->id],
            [
                'hourly_rate' => 25.50,
                'target_hours_month' => 160.00,
                'vacation_days_entitlement' => 25.00,
            ],
        );
    }
}
