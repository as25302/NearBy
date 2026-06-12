@extends('layouts.guest')

@section('content')
    @if (session('status'))
        <div style="background: #d4edda; color: #155724; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem; font-size: 14px;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @if ($errors->has('email'))
                <span style="color: #e74c3c; font-size: 13px; display: block; margin-top: 0.25rem;">
                    {{ $errors->first('email') }}
                </span>
            @endif
        </div>

        <div style="margin-top: 1rem;">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
            @if ($errors->has('password'))
                <span style="color: #e74c3c; font-size: 13px; display: block; margin-top: 0.25rem;">
                    {{ $errors->first('password') }}
                </span>
            @endif
        </div>

        <div style="margin-top: 1rem; display: flex; align-items: center; gap: 0.5rem;">
            <input id="remember_me" type="checkbox" name="remember">
            <label for="remember_me" style="display: inline; margin-bottom: 0; font-size: 13px; color: #7f8c8d; font-weight: normal;">
                Remember me
            </label>
        </div>

        <div class="form-options" style="margin-top: 1.5rem;">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">
                    Forgot your password?
                </a>
            @endif
        </div>

        <button type="submit" style="margin-top: 0.5rem;">
            Log In
        </button>
    </form>
@endsection