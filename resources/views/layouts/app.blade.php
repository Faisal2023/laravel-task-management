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
<<<<<<< HEAD
    <body class="font-sans antialiased bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
=======
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
<<<<<<< HEAD
                <header class="bg-white dark:bg-gray-800 shadow">
=======
                <header class="bg-white shadow">
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

<<<<<<< HEAD
        <footer class="bg-white dark:bg-gray-800 shadow mt-8">
=======
        <footer class="bg-white shadow mt-8">
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
            <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 text-center">
                Created by Faisal Wahiduzzaman
            </div>
        </footer>
<<<<<<< HEAD

        <script>
            const theme = localStorage.getItem('theme');
            const html = document.documentElement;

            if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                html.classList.add('dark');
                document.getElementById('theme-icon-light').classList.add('hidden');
                document.getElementById('theme-icon-dark').classList.remove('hidden');
            } else {
                html.classList.remove('dark');
                document.getElementById('theme-icon-light').classList.remove('hidden');
                document.getElementById('theme-icon-dark').classList.add('hidden');
            }

            document.getElementById('theme-toggle').addEventListener('click', function() {
                if (html.classList.contains('dark')) {
                    html.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                    document.getElementById('theme-icon-light').classList.remove('hidden');
                    document.getElementById('theme-icon-dark').classList.add('hidden');
                } else {
                    html.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                    document.getElementById('theme-icon-light').classList.add('hidden');
                    document.getElementById('theme-icon-dark').classList.remove('hidden');
                }
            });
        </script>
=======
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
    </body>
</html>
