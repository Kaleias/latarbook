<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Report;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        

        $bookings = Booking::factory()->count(200)->create();

        
        foreach ($bookings as $booking) {
            if (fake()->boolean(50)) { // 50% chance to have reports
                Report::factory()->count(fake()->numberBetween(1, 3))->create([
                    'booking_id' => $booking->id,
                ]);
            }
        }
    }
}
