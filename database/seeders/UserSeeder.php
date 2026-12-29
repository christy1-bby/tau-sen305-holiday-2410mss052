<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Known accounts for testing (password: password).
        $accounts = [
            ['name' => 'Demo User', 'email' => 'demo@example.com'],
            ['name' => 'Ada Writer', 'email' => 'ada@example.com'],
            ['name' => 'Tunde Blogger', 'email' => 'tunde@example.com'],
        ];

        foreach ($accounts as $account) {
            User::firstOrCreate(
                ['email' => $account['email']],
                ['name' => $account['name'], 'password' => Hash::make('password')]
            );
        }
    }
}
