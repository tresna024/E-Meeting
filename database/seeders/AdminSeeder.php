<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $username = env('ADMIN_SEED_USERNAME');
        $password = env('ADMIN_SEED_PASSWORD');

        if (! $username || ! $password) {
            throw new \RuntimeException('Set ADMIN_SEED_USERNAME and ADMIN_SEED_PASSWORD before running AdminSeeder.');
        }

        User::updateOrCreate(
            ['username' => $username],
            [
                'name' => env('ADMIN_SEED_NAME', 'Administrator'),
                'email' => env('ADMIN_SEED_EMAIL'),
                'password' => Hash::make($password),
                'role' => 'admin',
                'is_active' => true,
            ]
        );
    }
}
