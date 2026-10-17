<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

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

            return redirect()->route('staff.schedules'); // Sends staff to their dashboard
        }

        // Changed key to 'email' so @error('email') shows the message in Blade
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

    public function showReset()
    {
        return view('authentication.resetpass');
    }

    public function showForgot()
    {
        return view('authentication.forgotpass');
    }

    public function reset()
    {
        // TODO: Implement password reset logic
        abort(404, 'Password reset not implemented yet.');
    }

    public function forgot()
    {
        // TODO: Implement forgot password logic
        abort(404, 'Forgot password not implemented yet.');
    }
}
