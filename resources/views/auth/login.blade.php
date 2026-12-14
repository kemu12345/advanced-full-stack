@extends('layouts.app')
@section('title', 'Sign In')
@section('content')
<div class="form-card" style="max-width:460px;">
    <h1 style="margin-top:0;">Sign In</h1>
    @include('partials.errors')
    <form action="{{ route('login') }}" method="POST">
        @csrf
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
                autocomplete="current-password"
                enterkeyhint="done"
                required
            >
        </div>
        <div class="field check">
            <input id="remember" name="remember" type="checkbox" value="1">
            <label for="remember">Remember me</label>
        </div>
        <button class="btn" type="submit">Sign In</button>
        <a class="btn btn-secondary" href="{{ route('register') }}">Create Account</a>
    </form>
</div>
@endsection
