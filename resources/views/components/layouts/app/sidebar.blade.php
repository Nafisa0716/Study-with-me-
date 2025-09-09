<aside class="w-64 bg-white dark:bg-gray-800 shadow-lg h-screen fixed top-0 left-0 flex flex-col">
    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
        <a href="{{ route('dashboard') }}" class="text-2xl font-bold text-indigo-600">
            🚀 {{ config('app.name', 'Laravel') }}
        </a>
    </div>

    <nav class="flex-1 p-6 space-y-4">
        <a href="{{ route('dashboard') }}" class="block text-gray-700 dark:text-gray-200 hover:text-indigo-500">
            📊 Dashboard
        </a>
        <a href="{{ route('teams.index') }}" class="block text-gray-700 dark:text-gray-200 hover:text-indigo-500">
            👥 Teams
        </a>
        <a href="{{ route('quizzes.index', ['team' => 1]) }}" class="block text-gray-700 dark:text-gray-200 hover:text-indigo-500">
            ❓ Quizzes
        </a>
        <a href="{{ route('flashcards.index', ['team' => 1]) }}" class="block text-gray-700 dark:text-gray-200 hover:text-indigo-500">
            🃏 Flashcards
        </a>
        <a href="{{ route('profile.edit') }}" class="block text-gray-700 dark:text-gray-200 hover:text-indigo-500">
            ⚙️ Settings
        </a>
    </nav>
</aside>
