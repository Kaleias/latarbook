<x-auth>
    <div class="login">

        <h2>RESET PASSWORD</h2>

        @if (session('success'))
            <div style="background: rgba(34, 197, 94, 0.1); border: 1px solid #22C55E; color: #22C55E; padding: 10px; border-radius: 6px; text-align: center; font-size: 0.85rem; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        @if (session('demo_code'))
            <div style="background: rgba(255, 215, 0, 0.1); border: 1px solid #FFD700; color: #FFD700; padding: 15px; border-radius: 6px; text-align: center; margin-bottom: 20px;">
                <strong>Demo mode:</strong> email sending is turned off, so your reset code is shown here.<br><br>
                <span style="font-size: 1.2rem; letter-spacing: 4px; font-family: monospace; color: #ffffff;">{{ session('demo_code') }}</span>
            </div>
        @endif

        <form action="{{ route('reset_pass') }}" method="POST">
            @csrf

            <div class="creds">
                <h2>Email</h2>
                <input type="email" name="email" value="{{ old('email', $email) }}" placeholder="someone@latar.com" required>

                @error('email')
                    <p class="invalid">{{ $message }}</p>
                @enderror

                <h2>6-Digit Code</h2>
                <input type="text" name="code" value="{{ session('demo_code') }}" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" placeholder="123456" required style="letter-spacing: 6px; font-family: monospace; font-size: 1.1rem;">

                @error('code')
                    <p class="invalid">{{ $message }}</p>
                @enderror

                <h2>New Password</h2>
                <input type="password" name="password" placeholder="********" required>

                @error('password')
                    <p class="invalid">{{ $message }}</p>
                @enderror

                <h2>Confirm New Password</h2>
                <input type="password" name="password_confirmation" placeholder="********" required>

                @error('password_confirmation')
                    <p class="invalid">{{ $message }}</p>
                @enderror

                <button type="submit">Confirm</button>
            </div>
        </form>

        <div style="text-align: center; margin-top: 15px;">
            <a style="background: none; color: #c4c4c4; text-decoration: underline;" href="{{ route('showForgot_pass') }}" id="sides">Didn't get a code? Send a new one</a>
        </div>

    </div>
</x-auth>
