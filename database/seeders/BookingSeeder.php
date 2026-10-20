<?php

namespace Database\Seeders;

use App\Models\Booking;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        // Generate 50 bookings spread across the timeline (-1 week to +3 weeks)
        Booking::factory()->count(200)->create();
    }
}
