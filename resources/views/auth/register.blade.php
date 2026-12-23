@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="mb-6 text-2xl font-bold text-gray-900">Create Account</h1>
    @include('partials.errors')
    <form action="{{ route('register') }}" method="POST" class="space-y-5">
        @csrf
        @foreach([
            ['name', 'Full name', 'text', 'name'],
            ['email', 'Email', 'email', 'username'],
        ] as [$field, $label, $type, $autocomplete])
            <div>
                <label for="{{ $field }}" class="mb-2 block text-sm font-medium text-gray-700">{{ $label }}</label>
                <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field) }}" autocomplete="{{ $autocomplete }}" required
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
            </div>
        @endforeach
        <div>
            <label for="password" class="mb-2 block text-sm font-medium text-gray-700">Password</label>
            <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
            <small class="mt-1 block text-sm text-gray-500">At least 8 characters.</small>
        </div>
        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-medium text-gray-700">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
        </div>
        <div class="flex flex-col gap-3 sm:flex-row">
            <button class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700" type="submit">Register</button>
            <a class="rounded-md border border-gray-300 px-4 py-2 text-center text-gray-700 hover:bg-gray-50" href="{{ route('login') }}">Sign In</a>
        </div>
    </form>
</div>
@endsection
