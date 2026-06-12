@extends('layouts.guest')

@section('content')
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            @if ($errors->has('name'))
                <span style="color: #e74c3c; font-size: 13px; display: block; margin-top: 0.25rem;">
                    {{ $errors->first('name') }}
                </span>
            @endif
        </div>

        <div style="margin-top: 1rem;">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
            @if ($errors->has('email'))
                <span style="color: #e74c3c; font-size: 13px; display: block; margin-top: 0.25rem;">
                    {{ $errors->first('email') }}
                </span>
            @endif
        </div>

        <div style="margin-top: 1rem;">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password">
            @if ($errors->has('password'))
                <span style="color: #e74c3c; font-size: 13px; display: block; margin-top: 0.25rem;">
                    {{ $errors->first('password') }}
                </span>
            @endif
        </div>

        <div style="margin-top: 1rem;">
            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
            @if ($errors->has('password_confirmation'))
                <span style="color: #e74c3c; font-size: 13px; display: block; margin-top: 0.25rem;">
                    {{ $errors->first('password_confirmation') }}
                </span>
            @endif
        </div>

        <div class="form-options" style="margin-top: 1.5rem;">
            <a href="{{ route('login') }}">
                Already registered?
            </a>
        </div>

        <button type="submit" style="margin-top: 0.5rem;">
            Register Client Account
        </button>
    </form>
@endsection