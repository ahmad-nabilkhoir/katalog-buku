<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Feather Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: linear-gradient(to bottom right, #77BEF0, #FFCB61, #EA5B6F);
            color: #093FB4 !important;
        }

        .card {
            background-color: #FFD8D8 !important;
            color: #093FB4 !important;
        }

        .bg-dark,
        .bg-gray-900 {
            background-color: black !important;
        }
    </style>

    <!-- Dark Mode Script -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const html = document.documentElement;
            const icon = document.getElementById("dark-icon");
            const toggle = document.getElementById("toggle-dark");

            if (localStorage.getItem("theme") === "dark") {
                html.classList.add("dark");
            } else {
                html.classList.remove("dark");
            }

            if (icon) {
                icon.setAttribute("data-feather", html.classList.contains("dark") ? "sun" : "moon");
                feather.replace();
            }

            toggle?.addEventListener("click", () => {
                html.classList.toggle("dark");
                localStorage.setItem("theme", html.classList.contains("dark") ? "dark" : "light");
                icon.setAttribute("data-feather", html.classList.contains("dark") ? "sun" : "moon");
                feather.replace();
            });
        });
    </script>
</head>

<body
    class="font-sans antialiased bg-gradient-to-br from-[#77BEF0] via-[#FFCB61] to-[#EA5B6F] text-gray-800 dark:bg-[#FFFCFB] dark:text-[#093FB4]">

    <div class="min-h-screen">
        @include('layouts.navigation')

        <!-- Page Header -->
        @isset($header)
            <header class="bg-[#FFD8D8] text-[#093FB4]">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main class="py-6 px-4 sm:px-6 lg:px-8">
            {{ $slot }}
        </main>
    </div>

    <!-- Dark Mode Toggle Button -->
    <button id="toggle-dark"
        class="fixed bottom-6 right-6 z-50 p-3 rounded-full bg-white dark:bg-gray-700 text-black dark:text-white shadow-xl hover:scale-110 transition duration-200 ease-in-out">

        <i id="dark-icon" data-feather="moon"></i>
    </button>


</body>


</html>
