<?php

use App\Events\MeetingStartingSoon;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
 * Runs every minute:
 * 1. Sends a "starting soon" alert for meetings starting 15 minutes from now
 *    (a one-minute window, so each meeting is alerted exactly once).
 * 2. Marks active bookings that have ended as completed.
 * 3. Deletes notifications that were read more than READ_NOTIFICATION_LIFETIME_MINUTES ago
 *    (they are already hidden from the bell menu; this keeps the table small).
 */
Schedule::call(function () {
    $windowStart = now()->startOfMinute()->addMinutes(15);
    $windowEnd = $windowStart->copy()->addMinute();

    $startingSoon = Booking::where('status', 'active')
        ->where('start_time', '>=', $windowStart)
        ->where('start_time', '<', $windowEnd)
        ->get();

    foreach ($startingSoon as $booking) {
        MeetingStartingSoon::dispatch($booking);
    }

    Booking::where('status', 'active')
        ->where('end_time', '<', now())
        ->update(['status' => 'completed']);

    DatabaseNotification::where('read_at', '<', now()->subMinutes(User::READ_NOTIFICATION_LIFETIME_MINUTES))->delete();

})->everyMinute();
