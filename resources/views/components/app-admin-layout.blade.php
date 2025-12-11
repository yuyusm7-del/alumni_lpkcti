<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;500;600;700;800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: "Poppins";
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900 flex">

        <aside class="w-64 bg-gray-800 text-white shadow-xl min-h-screen flex flex-col justify-between fixed sm:relative">
            <div>
                <div class="p-4 text-2xl font-semibold text-indigo-400 border-b border-gray-700">
                    Admin Panel
                </div>

                <nav class="mt-6">
                    <a href="{{ route('admin.dashboard') }}"
                        class="block py-2.5 px-4 rounded transition duration-200 @if(request()->routeIs('admin.dashboard')) bg-gray-700 font-bold @else hover:bg-gray-700 @endif">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.alumni.index') }}"
                        class="block py-2.5 px-4 rounded transition duration-200 @if(request()->routeIs('admin.alumni.*')) bg-gray-700 font-bold @else hover:bg-gray-700 @endif">
                        Manajemen Alumni
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-gray-700">
                <div class="text-sm font-medium text-gray-400 mb-2">{{ Auth::user()->name }} ({{ Auth::user()->role }})</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full py-2 px-4 text-left rounded text-red-400 hover:bg-gray-700 transition duration-200">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </aside>
        <div class="flex-1 overflow-x-hidden">

            @isset($header)
            <header class="bg-white dark:bg-gray-800 shadow">
                <div class="max-w-full mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
            @endisset

            <main>
                {{ $slot }}
            </main>
        </div>
    </div>
</body>

</html>