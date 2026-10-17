<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Room::create([
            'name' => 'Meeting Room 1',
            'floor' => 1,
            'capacity' => 20,
            'image' => 'room1.jpeg',
            'status' => 'partial',
            'amenities' => ['display', 'wifi'],
            'bookings_today' => 2,
        ]);
        Room::create([
            'name' => 'Meeting Room 2',
            'floor' => 2,
            'capacity' => 50,
            'image' => 'room2.jpeg',
            'status' => 'fully booked',
            'amenities' => ['display', 'wifi'],
            'bookings_today' => 3,
        ]);
        Room::create([
            'name' => 'Meeting Room 3',
            'floor' => 3,
            'capacity' => 10,
            'image' => 'room3.jpeg',
            'status' => 'available',
            'amenities' => ['display', 'whiteboard', 'wifi'],
            'bookings_today' => 0,
        ]);
        Room::create([
            'name' => 'Meeting Room 4',
            'floor' => 3,
            'capacity' => 10,
            'image' => 'room4.jpeg',
            'status' => 'partial',
            'amenities' => ['display', 'whiteboard', 'wifi'],
            'bookings_today' => 2,
        ]);
    }
}
