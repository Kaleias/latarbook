<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call(RoomSeeder::class);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        User::factory()->admin()->create([
            'email' => 'admin@test.com',
            'name' => 'Admin User',
            'department' => 'hr',   // admin has one too, doesn't matter
        ]);

        User::factory()->create([
            'email' => 'staff@test.com',
            'name' => 'Staff User',
            'role' => 'staff',
            'department' => 'hr',
        ]);

        User::factory()->count(20)->create();
    }
}
