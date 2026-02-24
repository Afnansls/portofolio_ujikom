<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen flex bg-gray-100">

            <!-- Sidebar -->
            <div class="w-64 bg-gray-800 text-white min-h-screen p-4">

                <h2 class="text-xl font-bold mb-6">Dashboard Penduduk</h2>

                <ul class="space-y-3">

                    <li>
                        <a href="{{ route('dashboard') }}" 
                        class="block p-2 rounded hover:bg-gray-700">
                            Dashboard
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('penduduk.index') }}" 
                        class="block p-2 rounded hover:bg-gray-700">
                            Data Penduduk
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('keluarga.index') }}"
                        class="block p-2 rounded hover:bg-gray-700 text-white">
                            Data Keluarga
                        </a>
                    </li>


                    {{-- <li>
                        <a href="{{ route('profile.edit') }}" 
                        class="block p-2 rounded hover:bg-gray-700">
                            Profile
                        </a>
                    </li> --}}

                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full text-left p-2 rounded hover:bg-red-600">
                                Logout
                            </button>
                        </form>
                    </li>

                </ul>
            </div>

            <!-- Content -->
            <div class="flex-1 p-6">
                {{ $slot }}
            </div>

        </div>
        </body>

</html>
