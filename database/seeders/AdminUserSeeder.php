<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $account = config('demo-accounts.admin');
        $admin = User::firstOrCreate(
            ['email' => $account['email']],
            fn () => [
                'name' => $account['name'],
                'password' => Hash::make($account['password']),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if ($admin->wasRecentlyCreated) {
            $admin->assignRole($account['role']);
        }

        $this->command->info("Admin user seeded: {$account['email']}");
    }
}
