<x-layouts.app :title="__('Quiz - '.$quiz->title)">
    <div class="mx-auto max-w-3xl space-y-6">
        <a class="text-indigo-700" href="{{ route('quizzes.index', $team) }}">← Back</a>
        @if (session('status'))
            <div class="rounded bg-green-100 px-4 py-2 text-green-900">{{ session('status') }}</div>
        @endif
        <form method="post" action="{{ route('quizzes.addQuestion', [$team, $quiz]) }}" class="grid gap-2">
            @csrf
            <textarea name="question" placeholder="Question" class="rounded border px-3 py-2" required></textarea>
            <div class="grid gap-2 md:grid-cols-2">
                <input name="options[]" placeholder="Option 1" class="rounded border px-3 py-2" required />
                <input name="options[]" placeholder="Option 2" class="rounded border px-3 py-2" required />
                <input name="options[]" placeholder="Option 3" class="rounded border px-3 py-2" />
                <input name="options[]" placeholder="Option 4" class="rounded border px-3 py-2" />
            </div>
            <input type="number" name="correct_index" min="0" max="3" class="w-32 rounded border px-3 py-2" placeholder="Correct index" required />
            <button class="w-fit rounded bg-indigo-600 px-4 py-2 text-white">Add question</button>
        </form>

        <form method="post" action="{{ route('quizzes.submit', [$team, $quiz]) }}" class="space-y-4">
            @csrf
            @foreach ($questions as $q)
                <div class="rounded border p-4">
                    <div class="font-medium">{{ $q->question }}</div>
                    <div class="mt-2 grid gap-2">
                        @foreach ($q->options as $idx => $opt)
                            <label class="flex items-center gap-2">
                                <input type="radio" name="answers[{{ $q->id }}]" value="{{ $idx }}" class="h-4 w-4" />
                                <span>{{ $opt }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach
            <button class="rounded bg-green-600 px-4 py-2 text-white">Submit</button>
        </form>
    </div>
    <script>
        // Visual feedback after submit handled by session status for simplicity.
    </script>
</x-layouts.app>


