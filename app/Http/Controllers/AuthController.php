<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
    public function login() {}
    public function reset() {}
    public function forgot() {}
}
