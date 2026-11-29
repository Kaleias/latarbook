<?php

use App\Models\Room;
use App\Models\User;
// use App\Models\Booking;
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
