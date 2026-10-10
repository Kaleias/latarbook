@extends('layouts.auth')

@section('content')
<div class="login">

    <h2>RESET PASSWORD</h2>

    <form action="#">
        @csrf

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
@endsection