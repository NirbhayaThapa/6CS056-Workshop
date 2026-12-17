
<nav class="bg-gray-900 text-white px-4 py-4">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 max-w-7xl mx-auto">

        <!-- Application Name -->
        <a href="{{ url('/') }}"
           class="text-xl font-bold hover:text-blue-300">
            Training Institute
        </a>

        <!-- Navigation Links -->
        <div class="flex flex-col md:flex-row md:items-center gap-3 md:gap-6">

            @guest
                <a href="{{ url('/register') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('register') ? 'bg-gray-700 text-blue-300' : '' }}">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('login') ? 'bg-gray-700 text-blue-300' : '' }}">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ url('/courses') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-blue-300' : '' }}">
                    Courses
                </a>

                <a href="{{ url('/students') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('students.*') ? 'bg-gray-700 text-blue-300' : '' }}">
                    Students
                </a>

                <!-- User Information -->
                <span class="text-gray-300 text-sm">
                    {{ auth()->user()->name }} - {{ auth()->user()->role }}
                </span>

                <!-- Logout Button -->
                <form method="POST" action="{{ url('/logout') }}">
                    @csrf

                    <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded-md
                        hover:bg-red-700 cursor-pointer">
                        Log Out
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
