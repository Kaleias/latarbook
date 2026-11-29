<?php

use App\Mail\PasswordResetCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['app.password_reset_show_code' => false]);
    Mail::fake();
});

/**
 * Request a code and return the code that was emailed.
 */
function requestResetCode(string $email): string
{
    test()->post(route('forgot_pass'), ['email' => $email]);

    $sentCode = null;
    Mail::assertSent(PasswordResetCode::class, function (PasswordResetCode $mail) use ($email, &$sentCode) {
        $sentCode = $mail->code;

        return $mail->hasTo($email);
    });

    return $sentCode;
}

test('requesting a reset emails a 6-digit code and stores it hashed', function () {
    $user = User::factory()->staff()->create(['email' => 'ali@latar.com']);

    $this->post(route('forgot_pass'), ['email' => 'ali@latar.com'])
        ->assertRedirect(route('showReset_pass', ['email' => 'ali@latar.com']))
        ->assertSessionHas('success');

    Mail::assertSent(PasswordResetCode::class, fn (PasswordResetCode $mail) => $mail->hasTo($user->email) && preg_match('/^\d{6}$/', $mail->code));

    $stored = DB::table('password_reset_tokens')->where('email', 'ali@latar.com')->value('token');
    expect($stored)->not->toMatch('/^\d{6}$/');
});

test('the correct code resets the password', function () {
    User::factory()->staff()->create(['email' => 'ali@latar.com']);
    $code = requestResetCode('ali@latar.com');

    $this->post(route('reset_pass'), [
        'email' => 'ali@latar.com',
        'code' => $code,
        'password' => 'brand-new-pass',
        'password_confirmation' => 'brand-new-pass',
    ])->assertRedirect(route('showlogin'));

    expect(Hash::check('brand-new-pass', User::where('email', 'ali@latar.com')->first()->password))->toBeTrue();
    expect(DB::table('password_reset_tokens')->count())->toBe(0);
});

test('a wrong code is rejected', function () {
    User::factory()->staff()->create(['email' => 'ali@latar.com']);
    $code = requestResetCode('ali@latar.com');
    $wrongCode = $code === '111111' ? '222222' : '111111';

    $this->post(route('reset_pass'), [
        'email' => 'ali@latar.com', 'code' => $wrongCode,
        'password' => 'brand-new-pass', 'password_confirmation' => 'brand-new-pass',
    ])->assertSessionHasErrors('code');

    expect(Hash::check('brand-new-pass', User::where('email', 'ali@latar.com')->first()->password))->toBeFalse();
});

test('an expired code is rejected', function () {
    User::factory()->staff()->create(['email' => 'ali@latar.com']);
    $code = requestResetCode('ali@latar.com');

    $this->travel(16)->minutes();

    $this->post(route('reset_pass'), [
        'email' => 'ali@latar.com', 'code' => $code,
        'password' => 'brand-new-pass', 'password_confirmation' => 'brand-new-pass',
    ])->assertSessionHasErrors('code');
});

test('five wrong codes cancel the code', function () {
    User::factory()->staff()->create(['email' => 'ali@latar.com']);
    $code = requestResetCode('ali@latar.com');
    $wrongCode = $code === '111111' ? '222222' : '111111';

    foreach (range(1, 5) as $attempt) {
        $this->post(route('reset_pass'), [
            'email' => 'ali@latar.com', 'code' => $wrongCode,
            'password' => 'brand-new-pass', 'password_confirmation' => 'brand-new-pass',
        ]);
    }

    expect(DB::table('password_reset_tokens')->count())->toBe(0);

    $this->post(route('reset_pass'), [
        'email' => 'ali@latar.com', 'code' => $code,
        'password' => 'brand-new-pass', 'password_confirmation' => 'brand-new-pass',
    ])->assertSessionHasErrors('code');
});

test('a mail failure shows a friendly error instead of crashing', function () {
    User::factory()->staff()->create(['email' => 'ali@latar.com']);
    Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP down'));

    $this->from(route('showForgot_pass'))
        ->post(route('forgot_pass'), ['email' => 'ali@latar.com'])
        ->assertRedirect(route('showForgot_pass'))
        ->assertSessionHasErrors('email');
});

test('in email mode the code is not shown on the website', function () {
    User::factory()->staff()->create(['email' => 'ali@latar.com']);
    $code = requestResetCode('ali@latar.com');

    $this->get(route('showReset_pass', ['email' => 'ali@latar.com']))
        ->assertOk()
        ->assertDontSee($code);
});

test('with show-code on, the code is shown on the reset page instead of emailed', function () {
    config(['app.password_reset_show_code' => true]);
    User::factory()->staff()->create(['email' => 'ali@latar.com']);

    $this->post(route('forgot_pass'), ['email' => 'ali@latar.com'])->assertSessionHas('reset_code');

    Mail::assertNothingSent();
});

test('admin can set a new password for a user', function () {
    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create(['email' => 'ali@latar.com', 'department' => 'hr']);

    $this->actingAs($admin)->put(route('account.update', $staff->id), [
        'name' => $staff->name,
        'email' => 'ali@latar.com',
        'role' => 'staff',
        'department' => 'hr',
        'new_password' => 'set-by-admin-1',
    ])->assertSessionHasNoErrors();

    expect(Hash::check('set-by-admin-1', $staff->fresh()->password))->toBeTrue();
});

test('leaving the new password blank keeps the old one', function () {
    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create(['email' => 'ali@latar.com', 'department' => 'hr']);
    $oldHash = $staff->password;

    $this->actingAs($admin)->put(route('account.update', $staff->id), [
        'name' => 'Ali', 'email' => 'ali@latar.com', 'role' => 'staff', 'department' => 'hr', 'new_password' => '',
    ])->assertSessionHasNoErrors();

    expect($staff->fresh()->password)->toBe($oldHash);
});
