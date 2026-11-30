<?php

use App\Models\BookingRequest;
use App\Models\User;
use App\Notifications\RequestProcessed;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\DatabaseNotification;

uses(RefreshDatabase::class);

/**
 * Give the user one "request approved" notification and return it.
 */
function notifyApproved(User $user, string $title = 'Sync'): DatabaseNotification
{
    $existingIds = $user->notifications()->pluck('id');
    $user->notify(new RequestProcessed(new BookingRequest(['title' => $title, 'admin_note' => null]), 'approve'));

    return $user->notifications()->whereNotIn('id', $existingIds)->first();
}

test('a user can remove a notification from the menu', function () {
    $staff = User::factory()->staff()->create();
    $notification = notifyApproved($staff);

    $this->actingAs($staff)->delete(route('notifications.destroy', $notification->id))->assertNoContent();

    expect($staff->notifications()->count())->toBe(0);
});

test('a user cannot remove someone else\'s notification', function () {
    $owner = User::factory()->staff()->create();
    $other = User::factory()->staff()->create();
    $notification = notifyApproved($owner);

    $this->actingAs($other)->delete(route('notifications.destroy', $notification->id))->assertNoContent();

    expect($owner->notifications()->count())->toBe(1);
});

test('guests cannot remove notifications', function () {
    $notification = notifyApproved(User::factory()->staff()->create());

    $this->delete(route('notifications.destroy', $notification->id))->assertRedirect();
    expect(DatabaseNotification::count())->toBe(1);
});

test('read notifications leave the menu ten minutes after being read; unread ones stay', function () {
    $staff = User::factory()->staff()->create();
    $unread = notifyApproved($staff, 'Unread one');
    $recentlyRead = notifyApproved($staff, 'Read just now');
    $expired = notifyApproved($staff, 'Read long ago');
    $unread->forceFill(['created_at' => now()->subDay()])->save();
    $recentlyRead->forceFill(['read_at' => now()->subMinutes(9)])->save();
    $expired->forceFill(['read_at' => now()->subMinutes(11)])->save();

    expect($staff->menuNotifications()->pluck('id')->all())
        ->toContain($unread->id, $recentlyRead->id)
        ->not->toContain($expired->id);

    $this->actingAs($staff)->get(route('staff.rooms'))
        ->assertOk()
        ->assertSee('Remove notification')
        ->assertDontSee('Read long ago');
});
