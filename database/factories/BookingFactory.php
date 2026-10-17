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

        // 2. Pick a random start hour between 8 AM and 4 PM (so it can end by 5 PM)
        $startHour = fake()->numberBetween(8, 16);
        $duration = fake()->numberBetween(1, 2); // 1 or 2 hours long
        $endHour = min(17, $startHour + $duration); // Cap at 5 PM

        // 3. Format the times
        $start = $date->format('Y-m-d').' '.str_pad($startHour, 2, '0', STR_PAD_LEFT).':00:00';
        $end = $date->format('Y-m-d').' '.str_pad($endHour, 2, '0', STR_PAD_LEFT).':00:00';

        return [
            // We use inRandomOrder()->first() to ensure we grab valid IDs from your database
            'room_id' => Room::inRandomOrder()->first()?->id ?? Room::factory(),
            'user_id' => User::inRandomOrder()->first()?->id ?? User::factory(),
            'title' => fake()->randomElement([
                'Weekly Sync', 'Project Discussion', 'Client Meeting',
                'Design Review', 'Marketing Strategy', 'HR Interview',
                'Budget Planning', 'Sprint Retrospective',
            ]),
            'start_time' => $start,
            'end_time' => $end,
            'attendees' => fake()->numberBetween(2, 15),
            'chairperson' => fake()->name(),
            'booked_by' => fake()->name(),
            'department' => fake()->randomElement(['hr', 'finance', 'it', 'marketing']),
            'status' => 'active',
        ];
    }
}
