<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;

class DepartmentUserSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Arr::except(config('demo-accounts'), 'admin') as $account) {
            $user = User::firstOrCreate(
                ['email' => $account['email']],
                fn () => [
                    'name' => $account['name'],
                    'password' => Hash::make($account['password']),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );

            if ($user->wasRecentlyCreated) {
                $user->assignRole($account['role']);
            }

            $this->command->info("{$account['label']} user: {$account['email']} [{$account['role']}]");
        }
    }
}
