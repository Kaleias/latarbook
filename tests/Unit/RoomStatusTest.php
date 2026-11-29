<?php

use App\Http\Controllers\DashboardController;
use App\Models\Booking;
use App\Models\Room;

/**
 * Runs DashboardController::calculateStatuses() on unsaved models (no database needed).
 *
 * @param  array<int, float>  $hoursPerBooking  hours booked today, one entry per booking in room 1
 */
function statusForBookedHours(array $hoursPerBooking): string
{
    $room = new Room;
    $room->id = 1;

    $start = now()->setTime(8, 0);
    $bookings = collect($hoursPerBooking)->map(function (float $hours) use (&$start) {
        $booking = new Booking(['room_id' => 1, 'start_time' => $start->copy(), 'end_time' => $start->copy()->addMinutes((int) ($hours * 60))]);
        $start = $start->copy()->addMinutes((int) ($hours * 60));

        return $booking;
    });

    $method = new ReflectionMethod(DashboardController::class, 'calculateStatuses');

    return $method->invoke(new DashboardController, collect([$room]), $bookings)[1];
}

test('a room with no bookings is available', function () {
    expect(statusForBookedHours([]))->toBe('available');
});

test('under 4 booked hours is available', function () {
    expect(statusForBookedHours([1, 2.5]))->toBe('available');
});

test('4 to under 7 booked hours is partial', function () {
    expect(statusForBookedHours([4]))->toBe('partial')
        ->and(statusForBookedHours([3, 3.5]))->toBe('partial');
});

test('7 or more booked hours is fully booked', function () {
    expect(statusForBookedHours([7]))->toBe('fully-booked')
        ->and(statusForBookedHours([4, 4]))->toBe('fully-booked');
});

test('bookings in other rooms do not count', function () {
    $room = new Room;
    $room->id = 1;
    $otherRoomBooking = new Booking(['room_id' => 2, 'start_time' => now()->setTime(8, 0), 'end_time' => now()->setTime(18, 0)]);

    $method = new ReflectionMethod(DashboardController::class, 'calculateStatuses');

    expect($method->invoke(new DashboardController, collect([$room]), collect([$otherRoomBooking]))[1])->toBe('available');
});
