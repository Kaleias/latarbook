<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookingFactory extends Factory
{
    public function definition(): array
    {
        // 1. Pick a random date between 1 week ago and 3 weeks from now
        $date = fake()->dateTimeBetween('-1 week', '+3 weeks');

        // 2. Define the available starting hours (8 AM to 4 PM)
        // This prevents a meeting from starting at 4:30 and ending at 5:30
        $startHour = fake()->numberBetween(8, 16);
        
        // 3. Dynamic Duration (1 or 2 hours)
        $duration = fake()->numberBetween(1, 2);
        
        // 4. Calculate End Hour and cap it at 5 PM (17:00)
        $endHour = min(17, $startHour + $duration);

        // 5. Format the times for the database
        $start = $date->format('Y-m-d') . ' ' . str_pad($startHour, 2, '0', STR_PAD_LEFT) . ':00:00';
        $end   = $date->format('Y-m-d') . ' ' . str_pad($endHour, 2, '0', STR_PAD_LEFT) . ':00:00';

        return [
            // Grabs a random existing room/user, or creates one if the DB is empty
            'room_id'     => Room::inRandomOrder()->first()?->id ?? Room::factory(),
            'user_id'     => User::inRandomOrder()->first()?->id ?? User::factory(),
            
            'title'       => fake()->randomElement([
                'Weekly Sync', 'Project Discussion', 'Client Meeting',
                'Design Review', 'Marketing Strategy', 'HR Interview',
                'Budget Planning', 'Sprint Retrospective',
            ]),
            
            'start_time'  => $start,
            'end_time'    => $end,
            
            'attendees'   => fake()->numberBetween(2, 15),
            'chairperson' => fake()->name(),
            'booked_by'   => fake()->name(),
            'department'  => fake()->randomElement(['hr', 'finance', 'it', 'marketing']),
            'status'      => 'active',
            
            // TODO: Add a 'description' column to the bookings table in the future.
        ];
    }
}
