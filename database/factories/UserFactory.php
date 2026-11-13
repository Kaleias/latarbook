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
        $date = $this->faker->dateTimeBetween('-1 week', '+3 weeks');

        // 2. Define the available starting hours (8 AM to 10 PM)
        $startHour = $this->faker->numberBetween(8, 22);
        
        // 3. Dynamic Duration (1 or 2 hours)
        $duration = $this->faker->numberBetween(1, 2);
        
        // Calculate End Hour and cap it at 12 AM (23:00)
        $endHour = min(23, $startHour + $duration);

        // 5. Format the times for the database
        $start = $date->format('Y-m-d') . ' ' . str_pad($startHour, 2, '0', STR_PAD_LEFT) . ':00:00';
        $end   = $date->format('Y-m-d') . ' ' . str_pad($endHour, 2, '0', STR_PAD_LEFT) . ':00:00';

        return [
            'room_id'     => Room::inRandomOrder()->first()?->id ?? Room::factory(),
            'user_id'     => User::inRandomOrder()->first()?->id ?? User::factory(),
            
            'title'       => $this->faker->randomElement([
                'Weekly Sync', 'Project Discussion', 'Client Meeting',
                'Design Review', 'Marketing Strategy', 'HR Interview',
                'Budget Planning', 'Sprint Retrospective',
            ]),
            
            'start_time'  => $start,
            'end_time'    => $end,
            
            'attendees'   => $this->faker->numberBetween(2, 15),
            'chairperson' => $this->faker->name(),
            'booked_by'   => $this->faker->name(),
            'department'  => $this->faker->randomElement(['hr', 'finance', 'it', 'marketing']),
            'status'      => 'active',
        ];
    }
}