<?php

use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Report;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

/**
 * Every application route behind the given middleware, as [method, uri] pairs with {params} replaced by 1.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function routesWithMiddleware(string $middleware): array
{
    return collect(Route::getRoutes()->getRoutes())
        ->filter(fn ($route) => in_array($middleware, $route->gatherMiddleware(), true))
        ->map(fn ($route) => [
            collect($route->methods())->reject(fn ($method) => $method === 'HEAD')->first(),
            preg_replace('/\{[^}]+\}/', '1', $route->uri()),
        ])
        ->values()
        ->all();
}

function securityRoom(string $name = 'Room A'): Room
{
    return Room::create(['name' => $name, 'floor' => 1, 'capacity' => 10, 'image' => 'room1.jpeg', 'status' => 'available', 'amenities' => ['wifi'], 'bookings_today' => 0]);
}

function securityBooking(Room $room, User $user, string $department, string $title = 'Meeting', ?Carbon\Carbon $start = null): Booking
{
    $start ??= now()->startOfWeek()->addDay()->setTime(10, 0);

    return Booking::create([
        'room_id' => $room->id, 'user_id' => $user->id, 'title' => $title,
        'start_time' => $start, 'end_time' => $start->copy()->addHour(),
        'attendees' => 3, 'chairperson' => 'Chair', 'booked_by' => 'Booker', 'department' => $department, 'status' => 'active',
    ]);
}

describe('authentication', function () {
    test('guests are redirected to the login page from every protected route', function () {
        $routes = routesWithMiddleware('auth');
        expect($routes)->not->toBeEmpty();

        foreach ($routes as [$method, $uri]) {
            $response = $this->call($method, '/'.ltrim($uri, '/'));

            expect($response->status())->toBeIn([302, 401], "{$method} /{$uri} should not be open to guests")
                ->and($response->status() === 302 ? $response->headers->get('Location') : route('showlogin'))
                ->toBe(route('showlogin'));
        }
    });

    test('a wrong password gives a generic error and does not log in', function () {
        User::factory()->staff()->create(['email' => 'ali@latar.com']);

        $this->post(route('login'), ['email' => 'ali@latar.com', 'password' => 'wrong-password'])
            ->assertSessionHasErrors(['email' => 'The provided credentials do not match our records.']);

        $this->assertGuest();
    });

    test('the session id changes after logging in (no session fixation)', function () {
        User::factory()->staff()->create(['email' => 'ali@latar.com']);
        $this->get(route('showlogin'));
        $sessionIdBefore = session()->getId();

        $this->post(route('login'), ['email' => 'ali@latar.com', 'password' => 'password']);

        $this->assertAuthenticated();
        expect(session()->getId())->not->toBe($sessionIdBefore);
    });

    test('logging out ends the session', function () {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)->post(route('logout'))->assertRedirect(route('showlogin'));

        $this->assertGuest();
        $this->get(route('staff.schedules'))->assertRedirect(route('showlogin'));
    });

    test('a deleted account cannot log in', function () {
        User::factory()->staff()->create(['email' => 'gone@latar.com'])->delete();

        $this->post(route('login'), ['email' => 'gone@latar.com', 'password' => 'password'])->assertSessionHasErrors('email');

        $this->assertGuest();
    });
});

describe('access control', function () {
    test('staff are blocked from every admin route', function () {
        $staff = User::factory()->staff()->create();
        $routes = routesWithMiddleware('admin');
        expect($routes)->not->toBeEmpty();

        foreach ($routes as [$method, $uri]) {
            $this->actingAs($staff)->call($method, '/'.ltrim($uri, '/'))
                ->assertStatus(403, "Staff should get 403 on {$method} /{$uri}");
        }
    });

    test('admins are blocked from staff-only routes', function () {
        $admin = User::factory()->admin()->create();

        foreach (routesWithMiddleware('staff') as [$method, $uri]) {
            $this->actingAs($admin)->call($method, '/'.ltrim($uri, '/'))
                ->assertStatus(403, "Admin should get 403 on {$method} /{$uri}");
        }
    });

    test('staff cannot approve their own request', function () {
        $staff = User::factory()->staff()->create();
        $request = BookingRequest::create([
            'user_id' => $staff->id, 'room_id' => securityRoom()->id, 'title' => 'Mine',
            'start_time' => now()->addDay()->setTime(10, 0), 'end_time' => now()->addDay()->setTime(11, 0),
            'attendees' => 2, 'department' => 'hr', 'reason' => 'x', 'status' => 'pending',
        ]);

        $this->actingAs($staff)->post(route('admin.requests.action', $request->id), ['action' => 'approve'])->assertForbidden();

        expect($request->fresh()->status)->toBe('pending');
        expect(Booking::count())->toBe(0);
    });
});

describe('data isolation between departments', function () {
    test('staff only see their own department on My Schedule', function () {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create(['department' => 'hr']);
        $room = securityRoom();
        securityBooking($room, $admin, 'hr', 'HR Weekly Sync');
        securityBooking($room, $admin, 'finance', 'Secret Finance Review', now()->startOfWeek()->addDays(2)->setTime(10, 0));

        $this->actingAs($staff)->get(route('staff.schedules'))
            ->assertOk()
            ->assertSee('HR Weekly Sync')
            ->assertDontSee('Secret Finance Review');
    });

    test('staff only see their own department on Reports', function () {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create(['department' => 'hr']);
        $room = securityRoom();
        securityBooking($room, $admin, 'hr', 'HR Upcoming', now()->addDay()->setTime(10, 0));
        securityBooking($room, $admin, 'finance', 'Finance Upcoming', now()->addDays(2)->setTime(10, 0));

        $this->actingAs($staff)->get(route('staff.reports.index'))
            ->assertOk()
            ->assertSee('HR UPCOMING')
            ->assertDontSee('FINANCE UPCOMING');
    });

    test('staff only see their own requests', function () {
        $staff = User::factory()->staff()->create();
        $colleague = User::factory()->staff()->create();
        $room = securityRoom();
        foreach ([[$staff, 'My Own Request'], [$colleague, 'Colleague Private Request']] as [$owner, $title]) {
            BookingRequest::create([
                'user_id' => $owner->id, 'room_id' => $room->id, 'title' => $title,
                'start_time' => now()->addDay()->setTime(10, 0), 'end_time' => now()->addDay()->setTime(11, 0),
                'attendees' => 2, 'department' => 'hr', 'reason' => 'x', 'status' => 'pending',
            ]);
        }

        $this->actingAs($staff)->get(route('staff.requests.index'))
            ->assertSee('MY OWN REQUEST')
            ->assertDontSee('COLLEAGUE PRIVATE REQUEST');
    });

    test('a password-protected report needs the right password even within the department', function () {
        Storage::fake();
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create(['department' => 'hr']);
        $booking = securityBooking(securityRoom(), $admin, 'hr');
        Storage::put('reports/minutes.pdf', 'content');
        $report = Report::create(['booking_id' => $booking->id, 'uploaded_by' => $admin->id, 'filename' => 'minutes.pdf', 'original_name' => 'minutes.pdf', 'password' => Hash::make('secret1')]);

        $this->actingAs($staff)->post(route('reports.download', $report->id), ['pass' => 'wrong'])->assertSessionHasErrors('file_password');
        $this->actingAs($staff)->post(route('reports.download', $report->id), ['pass' => 'secret1'])->assertOk()->assertDownload('minutes.pdf');
    });
});

describe('injection and cross-site scripting', function () {
    test('SQL injection attempts in dashboard filters do not break or leak anything', function () {
        $admin = User::factory()->admin()->create();
        securityRoom('Only Room');

        $this->actingAs($admin)->get('/admin/home?capacity='.urlencode('1 OR 1=1; DROP TABLE rooms;--').'&sort='.urlencode('name; DELETE FROM users'))
            ->assertOk();
        $this->actingAs($admin)->get('/admin/home?floor[]='.urlencode("1' OR '1'='1").'&amenities[]='.urlencode('"] OR 1=1 --'))
            ->assertOk();

        expect(Room::count())->toBe(1)->and(User::count())->toBe(1);
    });

    test('SQL injection in the login form does not log in', function () {
        User::factory()->admin()->create(['email' => 'admin@latar.com']);

        $this->post(route('login'), ['email' => "admin@latar.com' --", 'password' => "' OR '1'='1"])->assertSessionHasErrors();

        $this->assertGuest();
    });

    test('HTML in a booking title is shown as text, not run as a script', function () {
        $admin = User::factory()->admin()->create(['department' => 'hr']);
        securityBooking(securityRoom(), $admin, 'hr', '<script>alert("xss")</script>', now()->addDay()->setTime(10, 0));

        $this->actingAs($admin)->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertSee('&lt;script&gt;', false);
    });

    test('HTML in a request reason is escaped on the requests page', function () {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();
        BookingRequest::create([
            'user_id' => $staff->id, 'room_id' => securityRoom()->id, 'title' => 'Normal',
            'start_time' => now()->addDay()->setTime(10, 0), 'end_time' => now()->addDay()->setTime(11, 0),
            'attendees' => 2, 'department' => 'hr', 'reason' => '<img src=x onerror=alert(1)>', 'status' => 'pending',
        ]);

        $this->actingAs($admin)->get(route('admin.requests.index'))
            ->assertDontSee('<img src=x onerror=alert(1)>', false);
    });
});

describe('passwords and sensitive data', function () {
    test('passwords are stored hashed, never as plain text', function () {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('account.store'), [
            'name' => 'New Person', 'email' => 'new@latar.com', 'role' => 'staff', 'password' => 'PlainText123',
        ]);

        $stored = User::where('email', 'new@latar.com')->value('password');
        expect($stored)->not->toBe('PlainText123')->and(Hash::check('PlainText123', $stored))->toBeTrue();
    });

    test('password hashes are never exposed when a user is serialized', function () {
        $user = User::factory()->create();

        expect($user->toArray())->not->toHaveKey('password')->not->toHaveKey('remember_token');
    });

    test('changing your password needs the current password', function () {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)->post(route('account.password'), [
            'old_password' => 'not-my-password', 'password' => 'NewPass123', 'password_confirmation' => 'NewPass123',
        ])->assertSessionHasErrors('old_password');

        expect(Hash::check('password', $staff->fresh()->password))->toBeTrue();
    });

    test('report passwords are stored hashed', function () {
        Storage::fake();
        $admin = User::factory()->admin()->create();
        $booking = securityBooking(securityRoom(), $admin, 'hr');

        $this->actingAs($admin)->post(route('reports.store'), [
            'booking_id' => $booking->id, 'file' => UploadedFile::fake()->create('minutes.pdf', 10, 'application/pdf'), 'password' => 'lock123',
        ]);

        expect(Report::first()->password)->not->toBe('lock123')->and(Hash::check('lock123', Report::first()->password))->toBeTrue();
    });
});

describe('mass assignment', function () {
    test('staff cannot make themselves admin through the profile form', function () {
        $staff = User::factory()->staff()->create(['department' => 'hr']);

        $this->actingAs($staff)->post(route('account.profile'), ['name' => 'Sneaky', 'role' => 'admin', 'department' => 'finance']);

        expect($staff->fresh())->role->toBe('staff')->department->toBe('hr');
    });

    test('staff cannot change their email through the profile form', function () {
        $staff = User::factory()->staff()->create(['email' => 'me@latar.com']);

        $this->actingAs($staff)->post(route('account.profile'), ['name' => $staff->name, 'email' => 'boss@latar.com']);

        expect($staff->fresh()->email)->toBe('me@latar.com');
    });
});

describe('rate limiting', function () {
    test('login is limited to 10 attempts per minute', function () {
        foreach (range(1, 10) as $attempt) {
            $this->post(route('login'), ['email' => 'x@latar.com', 'password' => 'wrong']);
        }

        $this->post(route('login'), ['email' => 'x@latar.com', 'password' => 'wrong'])
            ->assertSessionHasErrors(['email' => 'Too many attempts. Please wait a minute and try again.']);
    });

    test('one person hitting the login limit does not lock out others on the same network', function () {
        User::factory()->create(['email' => 'other@latar.com', 'password' => 'password', 'role' => 'staff']);

        foreach (range(1, 11) as $attempt) {
            $this->post(route('login'), ['email' => 'x@latar.com', 'password' => 'wrong']);
        }

        $this->post(route('login'), ['email' => 'other@latar.com', 'password' => 'password'])
            ->assertSessionHasNoErrors();
        $this->assertAuthenticated();
    });

    test('forgot password is limited to 5 requests per minute', function () {
        User::factory()->create(['email' => 'ali@latar.com']);

        foreach (range(1, 5) as $attempt) {
            $this->post(route('forgot_pass'), ['email' => 'ali@latar.com']);
        }

        $this->post(route('forgot_pass'), ['email' => 'ali@latar.com'])
            ->assertSessionHasErrors(['email' => 'Too many attempts. Please wait a minute and try again.']);
    });

    test('the AI chat is limited to 10 messages per minute', function () {
        config(['services.featherless.key' => 'test-key']);
        Http::fake(['api.featherless.ai/*' => Http::response(['choices' => [['message' => ['content' => 'Hi']]]], 200)]);
        $staff = User::factory()->staff()->create();

        foreach (range(1, 10) as $message) {
            $this->actingAs($staff)->postJson(route('chat'), ['message' => 'hello'])->assertOk();
        }

        $this->actingAs($staff)->postJson(route('chat'), ['message' => 'hello'])->assertStatus(429);
    });
});

describe('forms and uploads', function () {
    test('login and reset forms include a CSRF token', function () {
        $this->get(route('showlogin'))->assertSee('name="_token"', false);
        $this->get(route('showForgot_pass'))->assertSee('name="_token"', false);
    });

    test('script files cannot be uploaded as reports', function () {
        Storage::fake();
        $admin = User::factory()->admin()->create();
        $booking = securityBooking(securityRoom(), $admin, 'hr');

        foreach (['shell.php', 'run.exe', 'page.html', 'script.js'] as $fileName) {
            $this->actingAs($admin)->post(route('reports.store'), [
                'booking_id' => $booking->id, 'file' => UploadedFile::fake()->create($fileName, 5),
            ])->assertSessionHasErrors('file');
        }

        expect(Report::count())->toBe(0);
    });

    test('room images must be real images', function () {
        Storage::fake();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.rooms.store'), [
            'name' => 'Room X', 'floor' => 1, 'capacity' => 5, 'image' => UploadedFile::fake()->create('fake.jpg', 5, 'text/plain'),
        ])->assertSessionHasErrors('image');

        expect(Room::count())->toBe(0);
    });
});
