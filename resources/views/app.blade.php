<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'StudyBuddy')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-r from-pink-100 via-purple-100 to-indigo-100 min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-gradient-to-b from-purple-600 to-indigo-700 text-white flex flex-col py-6 px-4 shadow-lg">
        <h1 class="text-2xl font-bold mb-8 text-center">📚 StudyBuddy</h1>
        <nav class="space-y-2">
            <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded-lg hover:bg-white/20 transition">🏠 Dashboard</a>
            <a href="{{ route('teams.index') }}" class="block px-4 py-2 rounded-lg hover:bg-white/20 transition">👥 Teams</a>
            <a href="{{ route('flashcards.index', ['team' => 1]) }}" class="block px-4 py-2 rounded-lg hover:bg-white/20 transition">🃏 Flashcards</a>
            <a href="{{ route('quizzes.index', ['team' => 1]) }}" class="block px-4 py-2 rounded-lg hover:bg-white/20 transition">❓ Quizzes</a>
            <a href="{{ route('sessions.whiteboard.index', ['session' => 1]) }}" class="block px-4 py-2 rounded-lg hover:bg-white/20 transition">📝 Whiteboard</a>
            <a href="{{ route('sessions.playlist.store', ['session' => 1]) }}" class="block px-4 py-2 rounded-lg hover:bg-white/20 transition">🎶 Playlist</a>
            <a href="{{ route('sessions.pomodoro.start', ['session' => 1]) }}" class="block px-4 py-2 rounded-lg hover:bg-white/20 transition">⏳ Pomodoro</a>
            <a href="{{ route('settings.profile') }}" class="block px-4 py-2 rounded-lg hover:bg-white/20 transition">⚙️ Settings</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-10">
        @yield('content')
    </main>

</body>
</html>



