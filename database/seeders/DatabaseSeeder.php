<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Seed Rooms
        $this->call(RoomSeeder::class);

        // 2. Seed Users (Admin & Staff)
        $admin = User::factory()->admin()->create([
            'email' => 'admin@test.com',
            'name' => 'Admin User',
            'department' => 'hr',
        ]);
        $admin->profile()->create([
            'department' => 'hr',
            'phone_number' => '012-1112222',
        ]);

        $staff = User::factory()->create([
            'email' => 'staff@test.com',
            'name' => 'Staff User',
            'role' => 'staff',
            'department' => 'hr',
        ]);
        $staff->profile()->create([
            'department' => 'hr',
            'phone_number' => '012-3334444',
        ]);

        User::factory()->count(20)->create();

        // 3. Seed Bookings
        $this->call(BookingSeeder::class);
    }
}
