<?php

namespace App\Http\Controllers;

use App\Mail\PasswordResetCode;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Throwable;

class AuthController extends Controller
{
    /**
     * How long a reset code stays valid, in minutes.
     */
    private const RESET_CODE_MINUTES = 15;

    /**
     * Wrong codes allowed before the code is cancelled.
     */
    private const MAX_RESET_ATTEMPTS = 5;

    public function showLogin()
    {
        return view('authentication.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($validated)) {
            $request->session()->regenerate();

            if (auth()->user()->role === 'admin') {
                return redirect()->route('adminHome');
            }

            return redirect()->route('staff.schedules');
        }

        throw ValidationException::withMessages([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('showlogin');
    }

    public function showReset(Request $request)
    {
        return view('authentication.resetpass', [
            'email' => $request->query('email'),
        ]);
    }

    public function showForgot()
    {
        return view('authentication.forgotpass');
    }

    /**
     * Send a 6-digit password reset code.
     *
     * The code is stored hashed in password_reset_tokens (replacing any earlier code for that email)
     * and is valid for RESET_CODE_MINUTES. Depending on PASSWORD_RESET_SHOW_CODE it is shown
     * on the reset page or sent to the user's email address.
     */
    public function forgot(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'We could not find a user with that email address.',
        ]);

        $user = User::where('email', $request->email)->first();
        $code = (string) random_int(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            ['token' => Hash::make($code), 'created_at' => now()]
        );
        RateLimiter::clear($this->resetAttemptsKey($user->email));

        if (config('app.password_reset_show_code')) {
            return redirect()->route('showReset_pass', ['email' => $user->email])->with('reset_code', $code);
        }

        try {
            Mail::to($user->email)->send(new PasswordResetCode($code, $user->name, self::RESET_CODE_MINUTES));
        } catch (Throwable $exception) {
            report($exception);

            return back()->withInput()->withErrors([
                'email' => 'We could not send the email right now. Please try again in a few minutes.',
            ]);
        }

        return redirect()->route('showReset_pass', ['email' => $user->email])
            ->with('success', "We sent a 6-digit code to {$user->email}. It expires in ".self::RESET_CODE_MINUTES.' minutes.');
    }

    /**
     * Check the 6-digit code and set the new password.
     *
     * After MAX_RESET_ATTEMPTS wrong codes the code is deleted and the user must request a new one.
     */
    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|digits:6',
            'password' => 'required|min:8|confirmed',
        ], [
            'code.digits' => 'The code is the 6 digits from the email.',
        ]);

        $email = $request->input('email');
        $attemptsKey = $this->resetAttemptsKey($email);
        $resetRecord = DB::table('password_reset_tokens')->where('email', $email)->first();

        $isExpired = $resetRecord && Carbon::parse($resetRecord->created_at)->addMinutes(self::RESET_CODE_MINUTES)->isPast();

        if (! $resetRecord || $isExpired) {
            return back()->withInput($request->only('email'))->withErrors([
                'code' => 'This code has expired or was never sent. Please request a new one.',
            ]);
        }

        if (! Hash::check($request->input('code'), $resetRecord->token)) {
            RateLimiter::hit($attemptsKey, self::RESET_CODE_MINUTES * 60);

            if (RateLimiter::tooManyAttempts($attemptsKey, self::MAX_RESET_ATTEMPTS)) {
                DB::table('password_reset_tokens')->where('email', $email)->delete();
                RateLimiter::clear($attemptsKey);

                return back()->withInput($request->only('email'))->withErrors([
                    'code' => 'Too many wrong codes. Please request a new code.',
                ]);
            }

            return back()->withInput($request->only('email'))->withErrors([
                'code' => 'That code is incorrect.',
            ]);
        }

        User::where('email', $email)->first()?->update([
            'password' => Hash::make($request->input('password')),
        ]);

        DB::table('password_reset_tokens')->where('email', $email)->delete();
        RateLimiter::clear($attemptsKey);

        return redirect()->route('showlogin')->with('success', 'Your password has been reset successfully. Please log in.');
    }

    /**
     * Rate limiter key for wrong reset code attempts on one email address.
     */
    private function resetAttemptsKey(string $email): string
    {
        return 'reset-code:'.strtolower($email);
    }
}
