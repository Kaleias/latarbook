<?php

use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeSoftDeleteRoom(string $name = 'Meeting Room 1'): Room
{
    return Room::create(['name' => $name, 'floor' => 1, 'capacity' => 10, 'image' => 'room1.jpeg', 'status' => 'available', 'amenities' => [], 'bookings_today' => 0]);
}

function makeSoftDeleteBooking(Room $room, User $user, $start, string $status = 'active'): Booking
{
    return Booking::create([
        'room_id' => $room->id, 'user_id' => $user->id, 'title' => 'Sync',
        'start_time' => $start, 'end_time' => $start->copy()->addHour(),
        'attendees' => 3, 'chairperson' => 'A', 'booked_by' => 'A', 'department' => 'hr', 'status' => $status,
    ]);
}

test('deleting a room keeps past bookings and cancels upcoming ones', function () {
    $admin = User::factory()->admin()->create(['department' => 'hr']);
    $room = makeSoftDeleteRoom();
    $past = makeSoftDeleteBooking($room, $admin, now()->subDays(2)->setTime(10, 0), 'completed');
    $future = makeSoftDeleteBooking($room, $admin, now()->addDays(2)->setTime(10, 0));

    $this->actingAs($admin)->delete(route('admin.rooms.destroy', $room->id))->assertSessionHas('success');

    $this->assertSoftDeleted('rooms', ['id' => $room->id]);
    expect($past->fresh())->not->toBeNull()->status->toBe('completed');
    expect($past->fresh()->room->name)->toBe('Meeting Room 1');
    expect($future->fresh()->status)->toBe('cancelled');
});

test('deleting a room rejects its pending requests', function () {
    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create();
    $room = makeSoftDeleteRoom();
    $request = BookingRequest::create([
        'user_id' => $staff->id, 'room_id' => $room->id, 'title' => 'Plan',
        'start_time' => now()->addDays(3)->setTime(10, 0), 'end_time' => now()->addDays(3)->setTime(11, 0),
        'attendees' => 2, 'department' => 'hr', 'reason' => 'x', 'status' => 'pending',
    ]);

    $this->actingAs($admin)->delete(route('admin.rooms.destroy', $room->id));

    expect($request->fresh())->status->toBe('rejected')->admin_note->toBe('The room was removed.');
    expect($staff->fresh()->unreadNotifications)->toHaveCount(1);
});

test('a deleted room cannot be booked or requested', function () {
    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create(['department' => 'hr']);
    $room = makeSoftDeleteRoom();
    $room->delete();

    $this->actingAs($admin)->post(route('bookings.store', $room->id), [
        'title' => 'X', 'start_time' => now()->addDay()->setTime(10, 0)->format('Y-m-d H:i:s'),
        'end_time' => now()->addDay()->setTime(11, 0)->format('Y-m-d H:i:s'), 'attendees' => 2,
        'chairperson' => 'A', 'booked_by' => 'A', 'department' => 'hr',
    ])->assertNotFound();

    $this->actingAs($staff)->post(route('rooms.request'), [
        'room_id' => $room->id, 'title' => 'X', 'start_time' => now()->addDay()->setTime(10, 0)->format('Y-m-d H:i:s'),
        'end_time' => now()->addDay()->setTime(11, 0)->format('Y-m-d H:i:s'), 'attendees' => 2, 'department' => 'hr', 'reason' => 'x',
    ])->assertSessionHasErrors('room_id');

    expect(Booking::count())->toBe(0)->and(BookingRequest::count())->toBe(0);
});

test('deleting a user keeps their bookings and blocks their login', function () {
    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create(['email' => 'leaver@latar.com', 'name' => 'Leaver']);
    $room = makeSoftDeleteRoom();
    $booking = makeSoftDeleteBooking($room, $staff, now()->subDay()->setTime(10, 0), 'completed');

    $this->actingAs($admin)->delete(route('account.destroy', $staff->id))->assertSessionHas('success');
    auth()->logout();

    $this->assertSoftDeleted('users', ['id' => $staff->id]);
    expect($booking->fresh())->not->toBeNull();
    expect($booking->fresh()->user->name)->toBe('Leaver');

    $this->post(route('login'), ['email' => 'leaver@latar.com', 'password' => 'password'])->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('re-adding a deleted user restores the old account', function () {
    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create(['email' => 'rejoin@latar.com']);
    $staff->delete();

    $this->actingAs($admin)->post(route('account.store'), [
        'name' => 'Rejoined', 'email' => 'rejoin@latar.com', 'role' => 'staff', 'department' => 'it', 'password' => 'newpassword1',
    ])->assertSessionHasNoErrors();

    expect(User::where('email', 'rejoin@latar.com')->count())->toBe(1);
    expect($staff->fresh())->trashed()->toBeFalse()->name->toBe('Rejoined')->department->toBe('it');
});

test('pages still load when a booking belongs to a deleted room', function () {
    $admin = User::factory()->admin()->create();
    $room = makeSoftDeleteRoom('Old Room');
    makeSoftDeleteBooking($room, $admin, now()->subDay()->setTime(10, 0), 'completed');
    makeSoftDeleteBooking($room, $admin, now()->startOfWeek()->addDay()->setTime(9, 0), 'completed');
    $room->delete();

    $this->actingAs($admin)->get(route('admin.bookings.index', ['filter' => 'past']))->assertOk()->assertSee('Old Room');
    $this->actingAs($admin)->get(route('admin.schedules'))->assertOk();
    $this->actingAs($admin)->get(route('reports.index', ['filter' => 'past']))->assertOk();
    $this->actingAs($admin)->get(route('adminHome'))->assertOk()->assertDontSee('Old Room');
});
