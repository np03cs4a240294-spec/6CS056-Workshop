<nav class="sidebar">
    <a href="{{ url('/') }}" class="brand">Training Institute</a>

    @auth
        <a href="{{ route('courses.index') }}"
           class="side-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">
            Courses
        </a>
        <a href="{{ route('students.index') }}"
           class="side-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
            Students
        </a>

        <div class="side-bottom">
            <div class="side-user">
                {{ auth()->user()->name }}
                <small>({{ auth()->user()->role }})</small>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn side-logout">Log Out</button>
            </form>
        </div>
    @endauth

    @guest
        <a href="{{ route('login') }}"
           class="side-link {{ request()->routeIs('login') ? 'active' : '' }}">
            Login
        </a>
        <a href="{{ route('register') }}"
           class="side-link {{ request()->routeIs('register') ? 'active' : '' }}">
            Register
        </a>
    @endguest
</nav>