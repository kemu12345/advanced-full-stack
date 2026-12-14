@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="form-card" style="max-width:460px;">
    <h1 style="margin-top:0;">Create Account</h1>
    @include('partials.errors')
    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="field">
            <label for="name">Full name</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                autocomplete="name"
                enterkeyhint="next"
                required
            >
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                autocomplete="username"
                spellcheck="false"
                enterkeyhint="next"
                required
            >
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input
                id="password"
                name="password"
                type="password"
                autocomplete="new-password"
                minlength="8"
                aria-describedby="password-help"
                enterkeyhint="next"
                required
            >
            <small id="password-help" class="muted">At least 8 characters.</small>
        </div>
        <div class="field">
            <label for="password_confirmation">Confirm Password</label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                minlength="8"
                enterkeyhint="done"
                required
            >
        </div>
        <button class="btn" type="submit">Register</button>
        <a class="btn btn-secondary" href="{{ route('login') }}">Sign In</a>
    </form>
</div>
@endsection
