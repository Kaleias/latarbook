<?php

use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Profile;
use App\Models\User;
use App\Notifications\MeetingAlert;
use App\Notifications\NewBookingRequest;
use App\Notifications\RequestProcessed;

test('an approved request notification says approved and links to My Requests', function () {
    $data = (new RequestProcessed(new BookingRequest(['title' => 'Team Sync']), 'approve'))->toArray(new User);

    expect($data)
        ->title->toBe('Request Approved')
        ->message->toBe('Your request for Team Sync was approved.')
        ->link->toBe(route('staff.requests.index'));
});

test('a rejected request notification includes the admin reason', function () {
    $request = new BookingRequest(['title' => 'Team Sync', 'admin_note' => 'Room under maintenance']);

    expect((new RequestProcessed($request, 'reject'))->toArray(new User))
        ->title->toBe('Request Rejected')
        ->message->toBe('Your request for Team Sync was rejected. Reason: Room under maintenance');
});

test('a new request notification falls back when the room is missing', function () {
    $data = (new NewBookingRequest(new BookingRequest(['title' => 'Sync']), 'Aisyah'))->toArray(new User);

    expect($data)
        ->message->toBe('Aisyah requested Unknown Room')
        ->link->toBe(route('admin.requests.index'));
});

test('the meeting reminder links admins and staff to their own schedule page', function () {
    $booking = new Booking(['title' => 'Budget Review']);
    $booking->id = 5;

    $admin = new User(['role' => 'admin']);
    $staff = new User(['role' => 'staff']);

    expect((new MeetingAlert($booking))->toArray($admin)['link'])->toBe(route('admin.schedules'))
        ->and((new MeetingAlert($booking))->toArray($staff)['link'])->toBe(route('staff.schedules'))
        ->and((new MeetingAlert($booking))->toArray($staff)['message'])->toBe('Your meeting "Budget Review" starts in 15 minutes!');
});

test('notifications are stored in the database channel only', function () {
    $user = new User;

    expect((new RequestProcessed(new BookingRequest, 'approve'))->via($user))->toBe(['database'])
        ->and((new NewBookingRequest(new BookingRequest, 'x'))->via($user))->toBe(['database'])
        ->and((new MeetingAlert(new Booking))->via($user))->toBe(['database']);
});

test('meeting alerts respect the Meeting alert setting', function () {
    $alertsOff = (new User)->setRelation('profile', new Profile(['meeting_alert' => false]));
    $alertsOn = (new User)->setRelation('profile', new Profile(['meeting_alert' => true]));

    expect((new MeetingAlert(new Booking))->via($alertsOff))->toBe([])
        ->and((new MeetingAlert(new Booking))->via($alertsOn))->toBe(['database']);
});
