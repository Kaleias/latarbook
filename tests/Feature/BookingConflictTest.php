<?php

use App\Models\User;
use App\Models\Room;
use App\Models\Booking;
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