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
    // --- 1. SEND 30-MINUTE ALERTS ---
    $targetTime = now()->addMinutes(30);
    
    $startingSoon = Booking::where('status', 'active')
        ->whereBetween('start_time', [
            $targetTime->copy()->subMinute(), 
            $targetTime->copy()->addMinute()
        ])->get();

    foreach ($startingSoon as $booking) {
        MeetingStartingSoon::dispatch($booking);
    }

    // --- 2. AUTO-COMPLETE PAST BOOKINGS ---
    Booking::where('status', 'active')
        ->where('end_time', '<', now())
        ->update(['status' => 'completed']);

})->everyMinute();