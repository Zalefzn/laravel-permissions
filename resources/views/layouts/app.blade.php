<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js (untuk dropdown & toggle menu) -->
    <script src="https://unpkg.com/alpinejs" defer></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body class="bg-gray-100 font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-indigo-600 to-purple-600 shadow-md" x-data="{ open: false, userMenu: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">

                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center space-x-2 text-white font-bold text-lg hover:opacity-90">
                        <i class="fa-solid fa-shield-halved text-xl"></i>
                        <span>{{ config('app.name', 'Laravel') }}</span>
                    </a>
                </div>

                <!-- Menu Desktop -->
                <div class="hidden md:flex items-center space-x-6 text-white">
                    @guest
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="hover:text-yellow-300 transition">{{ __('Login') }}</a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="hover:text-yellow-300 transition">{{ __('Register') }}</a>
                        @endif
                    @else
                        <a href="{{ route('users.index') }}" class="hover:text-yellow-300 transition">Manage Users</a>
                        <a href="{{ route('roles.index') }}" class="hover:text-yellow-300 transition">Manage Role</a>
                        <a href="{{ route('products.index') }}" class="hover:text-yellow-300 transition">Manage Product</a>

                        <!-- Dropdown User -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 hover:text-yellow-300 focus:outline-none">
                                <span>{{ Auth::user()->name }}</span>
                                <i class="fa-solid fa-caret-down"></i>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                x-transition
                                class="absolute right-0 mt-2 w-44 bg-white text-gray-700 rounded-lg shadow-lg border border-gray-200 z-50">
                                <a href="{{ route('logout') }}"
                                   class="block px-4 py-2 hover:bg-gray-100"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    {{ __('Logout') }}
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                    @csrf
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>

                <!-- Mobile Toggle -->
                <div class="flex items-center md:hidden">
                    <button @click="open = !open" class="text-white focus:outline-none">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="md:hidden" x-show="open" x-transition>
            <div class="bg-indigo-700 text-white space-y-1 px-4 py-3">
                @guest
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="block hover:bg-indigo-600 rounded px-3 py-2">Login</a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="block hover:bg-indigo-600 rounded px-3 py-2">Register</a>
                    @endif
                @else
                    <a href="{{ route('users.index') }}" class="block hover:bg-indigo-600 rounded px-3 py-2">Manage Users</a>
                    <a href="{{ route('roles.index') }}" class="block hover:bg-indigo-600 rounded px-3 py-2">Manage Role</a>
                    <a href="{{ route('products.index') }}" class="block hover:bg-indigo-600 rounded px-3 py-2">Manage Product</a>
                    <a href="{{ route('logout') }}"
                       class="block hover:bg-indigo-600 rounded px-3 py-2"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>
                @endguest
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-xl p-6">
                @yield('content')
            </div>
        </div>
    </main>

</body>
</html>
