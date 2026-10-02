@extends('layouts.auth')

@section('content')
<div class="login">
    <h2>LOGIN</h2>

    <form action="/login" method="POST" class="checkbox">
        @csrf
        <div class="creds">
            <h2>Email</h2>
            <input name="email" type="email" placeholder="someone@gmail.com">
            
            @error('email')
                <p class="invalid">{{ $message }}</p>
            @enderror

            <br>

            <h2>Password</h2>
            <input name="password" type="password" placeholder="****">

            @error('password')
                <p class="invalid">{{ $message }}</p>
            @enderror
        
            <div class="fpass">
                <a href="/forgotpassword" id="sides">Forgot Password?</a>
            </div>

            <div class="remember-wrapper">
                <input type="checkbox" id="remember" name="remember" value="memory">
                <label for="remember">Remember Me</label>
            </div>

            <button type="submit">Login</button>
        </div>
    </form>
    
</div>
@endsection