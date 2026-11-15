<x-auth>
    <div class="login">

        <h2>RESET PASSWORD</h2>

        @if (session('demo_code'))
            <div style="background: rgba(255, 215, 0, 0.1); border: 1px solid #FFD700; color: #FFD700; padding: 15px; border-radius: 6px; text-align: center; margin-bottom: 20px;">
                <strong>System Notice:</strong> Because we do not currently have legal authority to purchase the custom domain for email routing, the secure reset token has been generated and displayed here.<br><br>
                <span style="font-size: 0.8rem; color: #C4C4C4;">(Token: <span style="font-family: monospace;">{{ session('demo_code') }}</span>)</span>
            </div>
        @endif

        <form action="{{ route('reset_pass') }}" method="POST">
            @csrf
            
            <input type="hidden" name="token" value="{{ request('token') }}">
            <input type="hidden" name="email" value="{{ request('email') }}">

            <div class="creds">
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

    </div>
</x-auth>