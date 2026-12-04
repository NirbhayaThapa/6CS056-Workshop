<nav>
    @guest
        <a href="{{ url('/register') }}">Register</a>
        <a href="{{ route('login') }}">Login</a>
    @endguest

    @auth
        <a href="{{ url('/courses') }}">Courses</a>
        <a href="{{ url('/students') }}">Students</a>
        <span>({{ auth()->user()->name }} - {{ auth()->user()->role }})</span>

        <form method="POST" action="{{ url('/logout') }}" style="display: inline;">
            @csrf
            <button type="submit">Log Out</button>
        </form>
    @endauth
</nav>