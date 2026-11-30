<?php

use App\Models\Booking;
use App\Models\Department;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the default departments exist after migrating', function () {
    expect(Department::pluck('code')->sort()->values()->all())->toBe(['finance', 'hr', 'it', 'marketing']);
});

test('admin can add a department and use it straight away', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('departments.store'), ['name' => 'Customer Service'])
        ->assertRedirect(route('account.index', ['tab' => 'departments']));

    $this->assertDatabaseHas('departments', ['code' => 'customer_service', 'name' => 'Customer Service']);

    $this->actingAs($admin)->post(route('account.store'), [
        'name' => 'New Agent',
        'email' => 'agent@latar.com',
        'role' => 'staff',
        'department' => 'customer_service',
        'password' => 'password123',
    ])->assertSessionHasNoErrors();

    $this->assertDatabaseHas('users', ['email' => 'agent@latar.com', 'department' => 'customer_service']);
});

test('duplicate department names are rejected', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('departments.store'), ['name' => 'Finance'])->assertSessionHasErrors('name');

    expect(Department::count())->toBe(4);
});

test('renaming keeps the code so existing data stays linked', function () {
    $admin = User::factory()->admin()->create();
    $hr = Department::where('code', 'hr')->first();

    $this->actingAs($admin)->put(route('departments.update', $hr), ['name' => 'Human Resources'])->assertRedirect();

    expect($hr->fresh())->code->toBe('hr')->name->toBe('Human Resources');
});

test('a department in use cannot be deleted', function () {
    $admin = User::factory()->admin()->create(['department' => 'finance']);
    $finance = Department::where('code', 'finance')->first();

    $this->actingAs($admin)->delete(route('departments.destroy', $finance))->assertSessionHasErrors('error');

    $this->assertDatabaseHas('departments', ['code' => 'finance']);
});

test('an unused department can be deleted', function () {
    $admin = User::factory()->admin()->create(['department' => 'hr']);
    $unused = Department::factory()->create();

    $this->actingAs($admin)->delete(route('departments.destroy', $unused))->assertSessionHasNoErrors();

    $this->assertDatabaseMissing('departments', ['id' => $unused->id]);
});

test('staff cannot manage departments', function () {
    $staff = User::factory()->staff()->create();

    $this->actingAs($staff)->post(route('departments.store'), ['name' => 'Shadow Team'])->assertForbidden();
    $this->actingAs($staff)->get(route('account.index', ['tab' => 'departments']))->assertOk()->assertDontSee('DEPARTMENTS');
});

test('bookings only accept departments that exist', function () {
    $admin = User::factory()->admin()->create();
    $room = Room::create(['name' => 'Room A', 'floor' => 1, 'capacity' => 10, 'image' => 'room1.jpeg', 'status' => 'available', 'amenities' => [], 'bookings_today' => 0]);

    $this->actingAs($admin)->post(route('bookings.store', $room->id), [
        'title' => 'Ghost Dept Meeting',
        'start_time' => now()->addDay()->setTime(10, 0)->format('Y-m-d H:i:s'),
        'end_time' => now()->addDay()->setTime(11, 0)->format('Y-m-d H:i:s'),
        'attendees' => 3,
        'chairperson' => 'Admin',
        'booked_by' => 'Admin',
        'department' => 'does_not_exist',
    ])->assertSessionHasErrors('department');

    expect(Booking::count())->toBe(0);
});

test('the departments tab lists departments for admins', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get(route('account.index', ['tab' => 'departments']))
        ->assertOk()
        ->assertSee('DEPARTMENTS')
        ->assertSee('Marketing');
});

test('a department name with an apostrophe keeps its delete confirmation intact', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    Department::create(['code' => 'womens_affairs', 'name' => "Women's Affairs"]);

    $this->actingAs($admin)->get(route('account.index', ['tab' => 'departments']))
        ->assertOk()
        ->assertSee('data-confirm="Delete the Women&#039;s Affairs department?"', false);
});

test('adding a duplicate department explains the problem', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    Department::create(['code' => 'sales', 'name' => 'Sales']);

    $this->actingAs($admin)->post(route('departments.store'), ['name' => 'Sales'])
        ->assertSessionHasErrors(['name' => 'A department with this name already exists.']);
});
