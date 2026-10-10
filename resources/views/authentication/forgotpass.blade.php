@extends('layouts.auth')

@section('content')
<div class="login">

    <h2>FORGOT PASSWORD?</h2>

    <form action="#">
        @csrf
        <div class="creds">
            <h2>Email</h2>
            <input name="email" type="email" placeholder="someone@gmail.com">

            @error('email')
                <p class="invalid">{{ $message }}</p>
            @enderror

            <button type="submit">Send Email</button>
        </div>
    </form>

    <div style="text-align: center;">
        <a style="background: none; color: #c4c4c4;" href="/login" id="sides">Back to login</a>
    </div>

</div>
@endsection