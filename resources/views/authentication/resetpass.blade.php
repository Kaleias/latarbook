<x-auth>
    <div class="login login--compact">

        <h2>RESET PASSWORD</h2>

        @if (session('success'))
            <div style="background: rgba(34, 197, 94, 0.1); border: 1px solid #22C55E; color: #22C55E; padding: 8px 12px; border-radius: 6px; text-align: center; font-size: 0.85rem;">
                {{ session('success') }}
            </div>
        @endif

        @if (session('reset_code'))
            <div style="background: rgba(88, 166, 255, 0.1); border: 1px solid #58a6ff; color: #58a6ff; padding: 8px 12px; border-radius: 6px; text-align: center; font-size: 0.85rem;">
                Your reset code is
                <span style="font-size: 1.05rem; letter-spacing: 3px; font-family: monospace; color: #ffffff; margin-left: 4px;">{{ session('reset_code') }}</span>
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
                <input type="text" name="code" value="{{ session('reset_code') }}" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" placeholder="123456" required style="letter-spacing: 6px; font-family: monospace; font-size: 1.1rem;">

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

        <div style="text-align: center; margin-top: 4px;">
            <a style="background: none; color: #c4c4c4; text-decoration: underline;" href="{{ route('showForgot_pass') }}" id="sides">Didn't get a code? Send a new one</a>
        </div>

    </div>
</x-auth>
