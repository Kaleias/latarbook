<?php

use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Department;
use App\Models\Room;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\SoftDeletes;

test('user passwords and remember tokens are hidden from arrays and JSON', function () {
    $user = new User(['name' => 'Ali', 'email' => 'ali@latar.com', 'password' => 'secret123']);

    expect($user->toArray())->not->toHaveKey('password')->not->toHaveKey('remember_token')
        ->and($user->toJson())->not->toContain('secret');
});

test('user passwords are hashed automatically when set', function () {
    $user = new User(['password' => 'secret123']);

    expect($user->password)->not->toBe('secret123')
        ->and(password_verify('secret123', $user->password))->toBeTrue();
});

test('only safe user fields can be mass assigned', function () {
    expect((new User)->getFillable())->toEqualCanonicalizing(['name', 'email', 'password', 'role', 'department', 'avatar'])
        ->and((new User)->isFillable('id'))->toBeFalse()
        ->and((new User)->isFillable('remember_token'))->toBeFalse();
});

test('booking and request times are cast to dates', function () {
    $booking = new Booking(['start_time' => '2026-12-01 09:00:00', 'end_time' => '2026-12-01 10:30:00']);
    $request = new BookingRequest(['start_time' => '2026-12-01 09:00:00']);

    expect($booking->start_time)->toBeInstanceOf(CarbonInterface::class)
        ->and($booking->start_time->diffInMinutes($booking->end_time))->toEqual(90)
        ->and($request->start_time)->toBeInstanceOf(CarbonInterface::class);
});

test('room amenities are stored as a list', function () {
    $room = new Room(['amenities' => ['wifi', 'display']]);

    expect($room->amenities)->toBe(['wifi', 'display'])
        ->and($room->getAttributes()['amenities'])->toBe('["wifi","display"]');
});

test('an empty department shows as N/A', function () {
    expect(Department::nameFor(null))->toBe('N/A')
        ->and(Department::nameFor(''))->toBe('N/A');
});

test('rooms and users are soft deleted', function () {
    expect(in_array(SoftDeletes::class, class_uses_recursive(Room::class)))->toBeTrue()
        ->and(in_array(SoftDeletes::class, class_uses_recursive(User::class)))->toBeTrue();
});
