<x-auth>
    <div class="login">
        <h2>LOGIN</h2>
        @if (session('success'))
            <div style="background: rgba(34, 197, 94, 0.1); border: 1px solid #22C55E; color: #22C55E; padding: 10px; border-radius: 6px; text-align: center; font-size: 0.85rem; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="creds">
                <h2>Email</h2>
                <input name="email" type="email" value="{{ old('email') }}" required>
                
                @error('email')
                    <p class="email">{{ $message }}</p>
                @enderror

                <h2>Password</h2>
                <input name="password" type="password" required>

                <div class="fpass">
                    <a href="{{ route('showForgot_pass') }}" id="sides">Forgot Password?</a>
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