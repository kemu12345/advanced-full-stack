<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
<div class="flex min-h-screen flex-col">
    @include('components.navbar')
    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 sm:px-6 lg:px-8">
        @if(session('success'))
            @include('components.alert', ['message' => session('success')])
        @endif
        @yield('content')
    </main>
    @include('components.footer')
</div>
</body>
</html>
