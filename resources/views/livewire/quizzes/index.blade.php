<x-layouts.app :title="__('Quizzes - '.$team->name)">
    <div class="mx-auto max-w-3xl space-y-4">
        @if (session('status'))
            <div class="rounded bg-green-100 px-4 py-2 text-green-900">{{ session('status') }}</div>
        @endif
        <form method="post" action="{{ route('quizzes.store', $team) }}" class="flex gap-2">
            @csrf
            <input name="title" placeholder="New quiz title" class="flex-1 rounded border px-3 py-2" required />
            <button class="rounded bg-indigo-600 px-4 py-2 text-white">Create</button>
        </form>
        <div class="grid gap-3">
            @foreach ($quizzes as $quiz)
                <a class="rounded border p-3 hover:bg-indigo-50" href="{{ route('quizzes.show', [$team, $quiz]) }}">
                    <div class="font-medium">{{ $quiz->title }}</div>
                    <div class="text-sm text-gray-600">{{ $quiz->questions_count }} questions</div>
                </a>
            @endforeach
        </div>
    </div>
</x-layouts.app>


