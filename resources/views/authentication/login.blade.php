<x-auth>
<div class="login">
    <h2>LOGIN</h2>

    @error('credentials')
        <p style="color:red;">{{ $message }}</p>
    @enderror
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="creds">
            <h2>Email</h2>
            <input name="email" type="email" placeholder="someone@gmail.com" value = "{{ old('email') }}">
            
            @error('email')
                <p class="email">{{ $message }}</p>
            @enderror

            <br>

            <h2>Password</h2>
            <input name="password" type="password" placeholder="****">

            <div class="fpass">
                <a href="forgot_pass" id="sides">Forgot Password?</a>
            </div>

            <div class="remember-wrapper">
                <input type="checkbox" id="remember" name="remember" value="memory">
                <label for="remember">Remember Me</label>
            </div>

            <button type="submit">Login</button>
        </div>
    </form>
    
</div>
</x-auth>