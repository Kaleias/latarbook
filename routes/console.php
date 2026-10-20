<?php

use App\Events\MeetingStartingSoon;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    // Find active bookings starting exactly in 30 minutes
    $targetTime = now()->addMinutes(30);
    
    $bookings = Booking::where('status', 'active')
        ->whereBetween('start_time', [
            $targetTime->copy()->subMinute(), 
            $targetTime->copy()->addMinute()
        ])->get();

    foreach ($bookings as $booking) {
        MeetingStartingSoon::dispatch($booking);
    }
})->everyMinute();