<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">

    @include('components.navbar')

    <main class="min-h-[calc(100vh-4rem)] flex items-center justify-center px-4 py-10">

        <div class="w-full max-w-md bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">

            <!-- Heading -->
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-gray-900">
                    Login
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Sign in to your account to continue.
                </p>
            </div>

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-md">
                    <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Login Form -->
            <form method="POST" action="{{ url('/login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                        Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="block w-full px-4 py-2 border border-gray-300 rounded-md bg-white text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                        placeholder="Enter your email"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                        Password
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        class="block w-full px-4 py-2 border border-gray-300 rounded-md bg-white text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                        placeholder="Enter your password"
                    >
                </div>

                <!-- Login Button -->
                <button
                    type="submit"
                    class="w-full px-4 py-2 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Log In
                </button>

            </form>

            <!-- Register Link -->
            <p class="text-sm text-center text-gray-600 mt-6">
                Don't have an account?

                <a
                    href="{{ url('/register') }}"
                    class="text-blue-600 font-medium hover:text-blue-800 hover:underline"
                >
                    Register here
                </a>
            </p>

        </div>

    </main>

</body>
</html>
