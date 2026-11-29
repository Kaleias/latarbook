<?php

use App\Models\Booking;
use App\Models\Room;
// use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

test('the ai can successfully book a room via tool calling', function () {
    // Fake API key; the HTTP call itself is faked below
    config(['services.featherless.key' => 'test-key']);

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

    // 2. Fake the AI API response
    // We are telling Laravel: "When the code calls Featherless, don't actually call it. Return this fake JSON instead."
    Http::fake([
        'api.featherless.ai/*' => Http::response([
            'choices' => [
                [
                    'message' => [
                        'tool_calls' => [
                            [
                                'id' => 'call_123',
                                'function' => [
                                    'name' => 'book_room',
                                    'arguments' => json_encode([
                                        'room_id' => $room->id,
                                        'title' => 'AI Generated Meeting',
                                        'start_time' => '2026-11-20 09:00:00',
                                        'end_time' => '2026-11-20 11:00:00',
                                    ]),
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    // 3. Act: Send a message to the chat endpoint
    $response = $this->actingAs($admin)->postJson(route('chat'), [
        'message' => 'Book Room 1 for me on Nov 20th from 9 to 11 AM.',
    ]);

    // 4. Assert: Check if the AI replied successfully
    $response->assertStatus(200);
    $response->assertJsonFragment(['reply' => 'Booking confirmed! ID: 1']);

    // 5. Assert: Check if the booking was ACTUALLY created in the database
    $this->assertDatabaseHas('bookings', [
        'room_id' => $room->id,
        'title' => 'AI Generated Meeting',
        'user_id' => $admin->id,
    ]);
});

test('the model reasoning is removed from chat replies', function () {
    config(['services.featherless.key' => 'test-key']);
    $staff = User::factory()->staff()->create();

    Http::fake([
        'api.featherless.ai/*' => Http::response([
            'choices' => [[
                'message' => ['content' => 'Use natural language. Keep it to 1-2 sentences.</think>Hello! How can I help you book a room today?'],
            ]],
        ], 200),
    ]);

    $this->actingAs($staff)->postJson(route('chat'), ['message' => 'testing'])
        ->assertOk()
        ->assertExactJson(['reply' => 'Hello! How can I help you book a room today?']);
});

test('room availability is answered from real bookings without a second AI call', function () {
    config(['services.featherless.key' => 'test-key']);
    $staff = User::factory()->staff()->create();
    $busyRoom = Room::create(['name' => 'Busy Room', 'floor' => 1, 'capacity' => 10, 'image' => 'room1.jpeg', 'status' => 'available', 'amenities' => [], 'bookings_today' => 0]);
    Room::create(['name' => 'Quiet Room', 'floor' => 1, 'capacity' => 10, 'image' => 'room1.jpeg', 'status' => 'available', 'amenities' => [], 'bookings_today' => 0]);

    $this->travelTo(now()->setTime(10, 0));
    Booking::create([
        'room_id' => $busyRoom->id, 'user_id' => $staff->id, 'title' => 'Sync',
        'start_time' => now()->setTime(9, 30), 'end_time' => now()->setTime(11, 0),
        'attendees' => 3, 'chairperson' => 'A', 'booked_by' => 'A', 'department' => 'hr', 'status' => 'active',
    ]);

    Http::fake([
        'api.featherless.ai/*' => Http::response([
            'choices' => [[
                'message' => ['tool_calls' => [['id' => 'call_1', 'function' => ['name' => 'check_availability', 'arguments' => '{}']]]],
            ]],
        ], 200),
    ]);

    $this->actingAs($staff)->postJson(route('chat'), ['message' => 'Which rooms are free?'])
        ->assertOk()
        ->assertExactJson(['reply' => 'Right now: Busy Room is in use until 11:00 AM; Quiet Room is free for the rest of today.']);

    Http::assertSentCount(1);
});
