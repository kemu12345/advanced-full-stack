@extends('layouts.app')
@section('title', 'Sign In')
@section('content')
<div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="mb-6 text-2xl font-bold text-gray-900">Sign In</h1>
    @include('partials.errors')
    <form action="{{ route('login') }}" method="POST" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-gray-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
        </div>
        <div>
            <label for="password" class="mb-2 block text-sm font-medium text-gray-700">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
        </div>
        <label class="flex items-center gap-2 text-sm text-gray-700">
            <input id="remember" name="remember" type="checkbox" value="1" class="rounded border-gray-300">
            Remember me
        </label>
        <div class="flex flex-col gap-3 sm:flex-row">
            <button class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700" type="submit">Sign In</button>
            <a class="rounded-md border border-gray-300 px-4 py-2 text-center text-gray-700 hover:bg-gray-50" href="{{ route('register') }}">Create Account</a>
        </div>
    </form>
</div>
@endsection
