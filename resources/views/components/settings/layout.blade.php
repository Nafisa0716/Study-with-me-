<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
    <div class="grid grid-cols-4 gap-6">
        <!-- Sidebar Navigation -->
        <aside class="col-span-1 space-y-4">
            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 rounded-lg bg-indigo-500 text-white hover:bg-indigo-600">
                Profile
            </a>
            <a href="{{ route('teams.index') }}" class="block px-4 py-2 rounded-lg bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 hover:bg-gray-300 dark:hover:bg-gray-600">
                Teams
            </a>
        </aside>

        <!-- Settings Content -->
        <main class="col-span-3 bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
            {{ $slot }}
        </main>
    </div>
</div>

