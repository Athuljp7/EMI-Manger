<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DeveloperUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'dev@example.com'],
            [
                'name' => 'developer',
                'password' => 'Test@Password123#',
                'email_verified_at' => now(),
            ]
        );
    }
}
