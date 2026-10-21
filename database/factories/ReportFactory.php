<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ReportFactory extends Factory
{
    public function definition(): array
    {
        // Pick a random file name and extension
        $extensions = ['pdf', 'docx', 'png', 'jpg'];
        $extension = fake()->randomElement($extensions);
        
        // Generate a fake but realistic looking filename
        $fileName = Str::slug(fake()->words(3, true)) . '.' . $extension;
        
        // Generate a random storage hash (like Laravel does)
        $storedName = Str::random(40) . '.' . $extension;

        return [
            // Link to a random existing booking
            'booking_id'    => Booking::inRandomOrder()->first()?->id ?? Booking::factory(),
            // Link to a random user (the uploader)
            'uploaded_by'   => User::inRandomOrder()->first()?->id ?? User::factory(),
            'filename'      => $storedName, 
            'original_name' => $fileName,
        ];
    }
}