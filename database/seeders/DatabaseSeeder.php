<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Seed Rooms
        $this->call(RoomSeeder::class);

        // 2. Create Admin Manually
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'department' => 'hr',
        ]);
        
        $admin->profile()->create([
            'department' => 'hr',
            'phone_number' => '012-1112222',
            'email_notification' => true,
            'meeting_alert' => true,
            'report_alert' => true,
            'language' => 'en',
        ]);

        // 3. Create Staff Manually
        $staff = User::create([
            'name' => 'Staff User',
            'email' => 'staff@test.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'department' => 'hr',
        ]);
        
        $staff->profile()->create([
            'department' => 'hr',
            'phone_number' => '012-3334444',
            'email_notification' => true,
            'meeting_alert' => true,
            'report_alert' => true,
            'language' => 'en',
        ]);

        // 3. Seed Bookings
        $this->call(BookingSeeder::class);
    }
}