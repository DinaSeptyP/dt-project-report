<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin user
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => bcrypt('password123'),
        ]);

        // Developer user
        $developer = User::factory()->create([
            'name' => 'Developer',
            'email' => 'developer@example.com',
            'role' => 'developer',
            'password' => bcrypt('password123'),
        ]);

        $this->call(ProjectSeeder::class);
    }
}
