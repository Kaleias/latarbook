<?php

use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Report;
use App\Models\Room;
use App\Models\User;
use App\Notifications\RequestProcessed;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeRoom(): Room
{
    return Room::create([
        'name' => 'Meeting Room 1',
        'floor' => 1,
        'capacity' => 10,
        'image' => 'room1.jpeg',
        'status' => 'available',
        'amenities' => ['wifi'],
        'bookings_today' => 0,
    ]);
}

test('staff cannot create accounts', function () {
    $staff = User::factory()->staff()->create();

    $this->actingAs($staff)->post(route('account.store'), [
        'name' => 'Sneaky Admin',
        'email' => 'sneaky@latar.com',
        'role' => 'admin',
        'password' => 'password123',
    ])->assertForbidden();

    $this->assertDatabaseMissing('users', ['email' => 'sneaky@latar.com']);
});

test('staff cannot promote themselves to admin', function () {
    $staff = User::factory()->staff()->create(['email' => 'staff1@latar.com', 'department' => 'hr']);

    $this->actingAs($staff)->put(route('account.update', $staff->id), [
        'name' => $staff->name,
        'email' => $staff->email,
        'role' => 'admin',
        'department' => 'hr',
    ])->assertForbidden();

    expect($staff->fresh()->role)->toBe('staff');
});

test('staff cannot delete other users', function () {
    $staff = User::factory()->staff()->create();
    $other = User::factory()->staff()->create();

    $this->actingAs($staff)->delete(route('account.destroy', $other->id))->assertForbidden();

    $this->assertDatabaseHas('users', ['id' => $other->id]);
});

test('admin can still create accounts', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('account.store'), [
        'name' => 'New Staff',
        'email' => 'newstaff@latar.com',
        'role' => 'staff',
        'department' => 'hr',
        'password' => 'password123',
    ])->assertRedirect();

    $this->assertDatabaseHas('users', ['email' => 'newstaff@latar.com']);
});

test('a booking request cannot be approved twice', function () {
    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create();
    $room = makeRoom();

    $bookingRequest = BookingRequest::create([
        'user_id' => $staff->id,
        'room_id' => $room->id,
        'title' => 'Team Sync',
        'start_time' => now()->addDay()->setTime(10, 0),
        'end_time' => now()->addDay()->setTime(11, 0),
        'attendees' => 4,
        'department' => 'hr',
        'reason' => 'Weekly sync',
        'status' => 'pending',
    ]);

    $this->actingAs($admin)->post(route('admin.requests.action', $bookingRequest->id), ['action' => 'approve']);
    $this->actingAs($admin)->post(route('admin.requests.action', $bookingRequest->id), ['action' => 'approve'])
        ->assertSessionHasErrors('error');

    $this->assertDatabaseCount('bookings', 1);
    expect($bookingRequest->fresh()->status)->toBe('approved');
});

test('a multi-day staff request is not saved', function () {
    $staff = User::factory()->staff()->create(['department' => 'hr']);
    $room = makeRoom();

    $this->actingAs($staff)->post(route('rooms.request'), [
        'room_id' => $room->id,
        'title' => 'Offsite',
        'start_time' => now()->addDay()->setTime(10, 0)->format('Y-m-d H:i:s'),
        'end_time' => now()->addDays(2)->setTime(11, 0)->format('Y-m-d H:i:s'),
        'attendees' => 4,
        'department' => 'hr',
        'reason' => 'Planning',
    ])->assertSessionHasErrors('end_time');

    $this->assertDatabaseCount('booking_requests', 0);
});

test('staff cannot download reports from another department', function () {
    $staff = User::factory()->staff()->create(['department' => 'hr']);
    $admin = User::factory()->admin()->create();
    $room = makeRoom();

    $booking = Booking::create([
        'room_id' => $room->id,
        'user_id' => $admin->id,
        'title' => 'Finance Review',
        'start_time' => now()->subDay()->setTime(10, 0),
        'end_time' => now()->subDay()->setTime(11, 0),
        'attendees' => 4,
        'chairperson' => 'Admin',
        'booked_by' => 'Admin',
        'department' => 'finance',
        'status' => 'completed',
    ]);

    $report = Report::create([
        'booking_id' => $booking->id,
        'uploaded_by' => $admin->id,
        'filename' => 'missing.pdf',
        'original_name' => 'finance.pdf',
    ]);

    $this->actingAs($staff)->get(route('reports.download', $report->id))->assertForbidden();
});

test('staff cannot request a room before working hours', function () {
    $staff = User::factory()->staff()->create(['department' => 'hr']);
    $room = makeRoom();

    $this->actingAs($staff)->post(route('rooms.request'), [
        'room_id' => $room->id,
        'title' => 'Early Call',
        'start_time' => now()->addDay()->setTime(6, 0)->format('Y-m-d H:i:s'),
        'end_time' => now()->addDay()->setTime(7, 0)->format('Y-m-d H:i:s'),
        'attendees' => 2,
        'department' => 'hr',
        'reason' => 'Overseas client',
    ])->assertSessionHasErrors('start_time');

    $this->assertDatabaseCount('booking_requests', 0);
});

test('saving the profile keeps the phone number', function () {
    $staff = User::factory()->staff()->create();
    $staff->profile()->create(['phone_number' => '0111111111']);

    $this->actingAs($staff)->post(route('account.profile'), [
        'name' => $staff->name,
        'phone_number' => '012-345 6789',
    ])->assertSessionHasNoErrors();

    expect($staff->profile->fresh()->phone_number)->toBe('0123456789');
});

test('opening notifications marks them as read', function () {
    $staff = User::factory()->staff()->create();
    $staff->notify(new RequestProcessed(
        new BookingRequest(['title' => 'Sync', 'admin_note' => null]),
        'approve'
    ));

    $this->actingAs($staff)->post(route('notifications.read'))->assertNoContent();

    expect($staff->fresh()->unreadNotifications)->toHaveCount(0);
});

test('admin can open the requests page on any database', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get(route('admin.requests.index'))->assertOk();
});

test('staff opening the account list tab are not shown an error', function () {
    $staff = User::factory()->staff()->create();

    $this->actingAs($staff)->get(route('account.index', ['tab' => 'list']))->assertOk();
});
