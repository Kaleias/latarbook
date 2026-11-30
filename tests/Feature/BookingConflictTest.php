<?php

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a user cannot book a room that is already booked during that time', function () {
    // 1. Setup
    $admin = User::factory()->create(['role' => 'admin']);
    $room = Room::create([
        'name' => 'Meeting Room 1',
        'floor' => 1,
        'capacity' => 10,
        'image' => 'room1.jpeg',
        'status' => 'available',
        'amenities' => ['wifi', 'display'],
        'bookings_today' => 0,
    ]);

    // 2. Create an existing booking
    Booking::create([
        'room_id' => $room->id,
        'user_id' => $admin->id,
        'title' => 'Existing Meeting',
        'start_time' => '2026-11-20 09:00:00',
        'end_time' => '2026-11-20 11:00:00',
        'attendees' => 5,
        'chairperson' => 'Admin',
        'booked_by' => 'Admin',
        'department' => 'hr',
        'status' => 'active',
    ]);

    // 3. Act: Try to book the SAME room at the SAME time
    $response = $this->actingAs($admin)->post(route('bookings.store', $room->id), [
        'title' => 'Overlapping Meeting',
        'start_time' => '2026-11-20 10:00:00', // Overlaps with the 9-11 booking
        'end_time' => '2026-11-20 12:00:00',
        'attendees' => 5,
        'chairperson' => 'Admin',
        'booked_by' => 'Admin',
        'department' => 'hr',
    ]);

    // 4. Assert: The response should be a validation error
    $response->assertSessionHasErrors('start_time');

    // 5. Assert: Only 1 booking should exist in the DB
    $this->assertDatabaseCount('bookings', 1);
});
/**
 * A future booking in a 10-person room, for the edit tests below.
 *
 * @return array{0: User, 1: Booking}
 */
function editableBooking(): array
{
    $admin = User::factory()->create(['role' => 'admin']);
    $room = Room::create(['name' => 'Small Room', 'floor' => 1, 'capacity' => 10, 'image' => 'room1.jpeg', 'status' => 'available', 'amenities' => [], 'bookings_today' => 0]);
    $booking = Booking::create([
        'room_id' => $room->id, 'user_id' => $admin->id, 'title' => 'Planning',
        'start_time' => now()->addDay()->setTime(10, 0), 'end_time' => now()->addDay()->setTime(11, 0),
        'attendees' => 5, 'chairperson' => 'Admin', 'booked_by' => 'Admin', 'department' => 'hr', 'status' => 'active',
    ]);

    return [$admin, $booking];
}

/**
 * Edit form data for the booking, with overrides.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function bookingEdit(Booking $booking, array $overrides = []): array
{
    return array_merge([
        'title' => $booking->title,
        'start_time' => $booking->start_time->format('Y-m-d H:i'),
        'end_time' => $booking->end_time->format('Y-m-d H:i'),
        'attendees' => $booking->attendees,
        'chairperson' => $booking->chairperson,
        'booked_by' => $booking->booked_by,
        'department' => $booking->department,
    ], $overrides);
}

test('editing a booking cannot put more attendees than the room fits', function () {
    [$admin, $booking] = editableBooking();

    $this->actingAs($admin)->put(route('admin.bookings.update', $booking->id), bookingEdit($booking, ['attendees' => 11]))
        ->assertSessionHasErrors('attendees');

    expect($booking->fresh()->attendees)->toBe(5);
});

test('editing a booking up to the room capacity works', function () {
    [$admin, $booking] = editableBooking();

    $this->actingAs($admin)->put(route('admin.bookings.update', $booking->id), bookingEdit($booking, ['attendees' => 10]))
        ->assertSessionHasNoErrors();

    expect($booking->fresh()->attendees)->toBe(10);
});

test('a booking cannot be moved into the past or shortened under 15 minutes', function () {
    [$admin, $booking] = editableBooking();

    $this->actingAs($admin)->put(route('admin.bookings.update', $booking->id), bookingEdit($booking, [
        'start_time' => now()->subDay()->setTime(10, 0)->format('Y-m-d H:i'),
        'end_time' => now()->subDay()->setTime(11, 0)->format('Y-m-d H:i'),
    ]))->assertSessionHasErrors('start_time');

    $this->actingAs($admin)->put(route('admin.bookings.update', $booking->id), bookingEdit($booking, [
        'end_time' => $booking->start_time->copy()->addMinutes(10)->format('Y-m-d H:i'),
    ]))->assertSessionHasErrors('end_time');
});

test('a room capacity cannot drop below an upcoming booking', function () {
    [$admin, $booking] = editableBooking();
    $room = $booking->room;
    $roomForm = ['name' => $room->name, 'floor' => $room->floor, 'amenities' => []];

    $this->actingAs($admin)->put(route('admin.rooms.update', $room->id), $roomForm + ['capacity' => 4])
        ->assertSessionHasErrors('capacity');
    expect($room->fresh()->capacity)->toBe(10);

    $this->actingAs($admin)->put(route('admin.rooms.update', $room->id), $roomForm + ['capacity' => 5])
        ->assertSessionHasNoErrors();
    expect($room->fresh()->capacity)->toBe(5);
});
