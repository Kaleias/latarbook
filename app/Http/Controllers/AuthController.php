<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('authentication.login');
    }
    public function showReset()
    {
        return view('authentication.resetpass');
    }
    public function showForgot()
    {
        return view('authentication.forgotpass');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('showlogin');
    }
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        if (Auth::attempt($validated)) {
            $request->session()->regenerateToken();

            if (auth()->user()->role === 'admin') {
                return redirect()->route('adminHome');
            }

            return redirect()->route('staffHome');
        }

        throw ValidationException::withMessages([
            'credentials' => 'The provided credentials do not match our records.',
        ]);
    }
    public function reset() {}
    public function forgot() {}
}
