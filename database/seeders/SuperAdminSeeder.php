<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        if (User::role('Super Admin')->exists()) {
            return;
        }

        $email = env('INITIAL_ADMIN_EMAIL', 'admin@itportal.local');
        $password = env('INITIAL_ADMIN_PASSWORD');

        if (empty($password)) {
            if (! app()->environment('local', 'testing')) {
                throw new \RuntimeException('INITIAL_ADMIN_PASSWORD must be set when seeding in non-local environments.');
            }
            $password = 'ChangeMe123!';
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => env('INITIAL_ADMIN_NAME', 'System Administrator'),
                'username' => env('INITIAL_ADMIN_USERNAME', 'admin'),
                'password' => Hash::make($password),
                'is_active' => true,
            ]
        );

        $user->assignRole('Super Admin');
    }
}
