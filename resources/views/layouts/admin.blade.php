<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} | Admin</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;500;600;700;800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: "Poppins";
        }

        /* Tambahkan beberapa CSS sederhana untuk layout sidebar */
        .admin-layout-grid {
            display: grid;
            grid-template-columns: 250px 1fr;
            /* Kolom 1: Sidebar (250px), Kolom 2: Konten */
            min-height: 100vh;
        }

        .sidebar {
            background-color: #2d3748;
            /* Warna dark/biru gelap */
            color: white;
            padding: 1rem;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="admin-layout-grid">

        <aside class="sidebar">
            @include('layouts.admin-sidebar') {{-- File baru untuk menu Admin --}}
        </aside>

        <div class="bg-gray-100 dark:bg-gray-900">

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
    @stack('scripts')
</body>

</html>