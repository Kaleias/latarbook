<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AuthController extends Controller
{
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
            $request->session()->regenerateToken();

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
        // Pass the token and email to the view
        return view('authentication.resetpass', [
            'token' => $request->token,
            'email' => $request->email
        ]);
    }

    public function showForgot()
    {
        return view('authentication.forgotpass');
    }

    public function forgot(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'We could not find a user with that email address.'
        ]);

        // 1. Generate a secure token
        $token = Str::random(64);

        // 2. Save to password_resets table (or similar)
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'email' => $request->email,
                'token' => $token,
                'created_at' => now()
            ]
        );

        // 3. Redirect directly to reset page (For presentation)
        // In production: Send email here, then redirect back with 'success'.
        return redirect()->route('showReset_pass', [
            'token' => $token, 
            'email' => $request->email
        ])->with('success', 'Identity verified. Please set a new password.');
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        // 1. Verify token exists and hasn't expired (60 minutes)
        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$resetRecord || \Carbon\Carbon::parse($resetRecord->created_at)->addMinutes(60)->isPast()) {
            return back()->withErrors(['email' => 'This password reset token is invalid or has expired.']);
        }

        // 2. Update the password
        $user = User::where('email', $request->email)->first();
        if ($user) {
            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        // 3. Delete the token so it can't be reused
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('showlogin')->with('success', 'Your password has been reset successfully. Please log in.');
    }
}