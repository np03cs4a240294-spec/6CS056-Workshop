<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-6xl flex-col gap-3 px-4 py-3 md:flex-row md:items-center md:justify-between md:px-6 lg:px-8">
        <a href="{{ route('courses.index') }}" class="text-xl font-bold tracking-tight">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-2">
            @auth
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : 'text-gray-300' }}">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : 'text-gray-300' }}">
                    Students
                </a>

                <span class="px-3 text-sm text-gray-400">
                    {{ auth()->user()->name }}
                    <span class="text-xs">({{ auth()->user()->role }})</span>
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-gray-700 hover:text-white">
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('login') ? 'bg-blue-600 text-white' : '' }}">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('register') ? 'bg-blue-600 text-white' : '' }}">
                    Register
                </a>
            @endguest
        </div>
    </div>
</nav>