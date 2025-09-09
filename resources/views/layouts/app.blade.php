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
<body class="font-sans antialiased min-h-screen" style="background: linear-gradient(120deg, #18181b 0%, #27272a 60%, #a5b4fc 100%);">
    <div class="min-h-screen flex flex-col">
        {{-- ✅ Navigation --}}
        <div class="w-full bg-white bg-opacity-10 backdrop-blur-lg shadow-lg border-b border-gray-700">
            @include('layouts.navigation')
        </div>
        {{-- ✅ Page Heading (optional) --}}
        <header class="w-full bg-white bg-opacity-10 backdrop-blur-lg shadow-lg border-b border-gray-700">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                @yield('header')
            </div>
        </header>
        {{-- ✅ Main Page Content --}}
        <main class="flex-1 flex justify-center items-center p-6">
            <div class="w-full max-w-6xl bg-white bg-opacity-20 backdrop-blur-lg rounded-2xl shadow-2xl p-8">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>

