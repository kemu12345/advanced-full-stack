<nav class="bg-gray-900 text-white" aria-label="Primary">
    <div class="mx-auto flex w-full max-w-6xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ url('/') }}" class="text-lg font-bold">Training Institute</a>
        <div class="flex flex-wrap items-center gap-2">
            @auth
                <a href="{{ route('students.index') }}" class="rounded px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}">Students</a>
                <a href="{{ route('courses.index') }}" class="rounded px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}">Courses</a>
                <span class="px-2 text-sm text-gray-300">{{ auth()->user()->name }}{{ auth()->user()->is_admin ? ' (Admin)' : '' }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="cursor-pointer rounded px-3 py-2 text-sm hover:bg-gray-700" type="submit">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="rounded px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-gray-700' : '' }}">Sign In</a>
                <a href="{{ route('register') }}" class="rounded px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-gray-700' : '' }}">Register</a>
            @endauth
        </div>
    </div>
</nav>
