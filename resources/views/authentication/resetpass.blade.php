<x-auth>
    <div class="login">

        <h2>RESET PASSWORD</h2>

        <form action="{{ route('reset_pass') }}" method="POST">
            @csrf
            
            {{-- Uncomment these if your controller requires them --}}
            {{-- <input type="hidden" name="token" value="{{ request('token') }}"> --}}
            {{-- <input type="hidden" name="email" value="{{ request('email') }}"> --}}

            <div class="creds">
                <h2>New Password</h2>
                <input type="password" name="password" placeholder="********">

                @error('password')
                    <p class="invalid">{{ $message }}</p>
                @enderror

                <h2>Confirm New Password</h2>
                <input type="password" name="password_confirmation" placeholder="********">

                @error('password_confirmation')
                    <p class="invalid">{{ $message }}</p>
                @enderror

                <button type="submit">Confirm</button>
            </div>
        </form>

    </div>
</x-auth>