<x-layouts.app :title="__('Teams')">
    <div class="mx-auto max-w-4xl space-y-6">
        @if (session('status'))
            <div class="rounded bg-green-100 px-4 py-2 text-green-900">{{ session('status') }}</div>
        @endif

        <form method="post" action="{{ route('teams.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-sm font-medium">Team name</label>
                <input name="name" class="w-full rounded border px-3 py-2" required />
                @error('name')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Max members (up to 10)</label>
                <input type="number" name="max_members" min="2" max="10" class="w-full rounded border px-3 py-2" />
            </div>
            <button class="rounded bg-indigo-600 px-4 py-2 text-white">Create team</button>
        </form>

        <div class="grid gap-4 md:grid-cols-2">
            @foreach ($teams as $team)
                <div class="rounded border p-4">
                    <div class="font-semibold">{{ $team->name }}</div>
                    <div class="text-sm text-gray-600">Owner: {{ $team->owner->name }}</div>
                    <div class="text-sm">Members: {{ $team->members->count() }} / {{ $team->max_members }}</div>
                    <a class="mt-2 inline-block text-indigo-700" href="{{ route('teams.sessions.index', $team) }}">View sessions</a>
                </div>
            @endforeach
        </div>

        {{ $teams->links() }}
    </div>
</x-layouts.app>


