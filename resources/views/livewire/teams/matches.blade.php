<x-layouts.app :title="__('Suggested Matches')">
    <div class="mx-auto max-w-3xl space-y-4">
        <h2 class="text-xl font-semibold">Suggested Matches</h2>
        <div class="grid gap-3">
            @forelse ($matches as $user)
                <div class="rounded border p-3">
                    <div class="font-medium">{{ $user->name }}</div>
                    <div class="text-sm text-gray-600">Courses: {{ $user->courses->pluck('code')->implode(', ') }}</div>
                    <div class="text-sm">Availability: {{ $user->availabilities->map(fn($a)=> strtoupper($a->day_of_week).' '.$a->start_time.'-'.$a->end_time)->implode(', ') }}</div>
                </div>
            @empty
                <p>No matches yet. Add availability and preferred courses.</p>
            @endforelse
        </div>
    </div>
</x-layouts.app>


