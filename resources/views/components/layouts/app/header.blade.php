<header class="bg-white dark:bg-gray-900 shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16">
        <!-- Logo -->
        <div class="flex-shrink-0">
            <a href="{{ route('dashboard') }}" class="text-2xl font-bold text-indigo-600">
                🚀 {{ config('app.name', 'Laravel') }}
            </a>
        </div>

        <!-- Navigation -->
        <nav class="flex items-center space-x-6">
            <a href="{{ route('dashboard') }}" class="text-gray-700 dark:text-gray-200 hover:text-indigo-500">
                Dashboard
            </a>
            <a href="{{ route('teams.index') }}" class="text-gray-700 dark:text-gray-200 hover:text-indigo-500">
                Teams
            </a>
            <a href="{{ route('profile.edit') }}" class="text-gray-700 dark:text-gray-200 hover:text-indigo-500">
                Settings
            </a>
        </nav>

        <!-- User Menu -->
        <div class="flex items-center space-x-4">
            <span class="text-gray-700 dark:text-gray-200">
                Hi, {{ Auth::user()->name }}
            </span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-red-500 hover:underline">Logout</button>
            </form>
        </div>
    </div>
</header>

