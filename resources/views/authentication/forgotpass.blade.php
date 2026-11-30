<x-auth>
    <div class="login">

        <h2>FORGOT PASSWORD?</h2>

        <form action="{{ route('forgot_pass') }}" method="POST">
            @csrf
            <div class="creds">
                <h2>Email</h2>
                <input name="email" type="email" value="{{ old('email') }}" placeholder="someone@gmail.com" required>

                @error('email')
                    <p class="invalid">{{ $message }}</p>
                @enderror

                <button type="submit">Send Code</button>
            </div>
        </form>

        <div style="text-align: center; margin-top: 15px;">
            <a style="background: none; color: #c4c4c4; text-decoration: underline;" href="{{ route('showlogin') }}" id="sides">Back to login</a>
        </div>

    </div>
</x-auth>