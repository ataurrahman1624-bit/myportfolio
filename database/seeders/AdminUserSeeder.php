<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the default admin user using credentials from .env (config/portfolio.php).
     */
    public function run(): void
    {
        $name = config('portfolio.admin.name');
        $email = config('portfolio.admin.email');
        $password = config('portfolio.admin.password');

        if (blank($email) || blank($password)) {
            $this->command?->warn('Skipping AdminUserSeeder: ADMIN_EMAIL or ADMIN_PASSWORD is empty.');
            return;
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name ?: 'Admin',
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );
    }
}
