
<x-layouts.app :title="__('Create Flashcard')">
    <div class="min-h-screen flex items-center justify-center" style="background: linear-gradient(120deg, #18181b 0%, #27272a 60%, #a5b4fc 100%);">
        <div class="w-full max-w-2xl space-y-8 rounded-2xl shadow-2xl overflow-hidden bg-white bg-opacity-20 backdrop-blur-lg p-8">
            <h2 class="text-2xl font-bold text-indigo-200 mb-6 text-center">Create a Flashcard Set</h2>
            @if (session('status'))
                <div class="rounded-xl bg-green-600 bg-opacity-30 px-4 py-2 text-green-100 font-bold shadow text-center">{{ session('status') }}</div>
            @endif
            <form method="post" action="{{ route('flashcards.globalStoreSet') }}" class="flex gap-2 mb-8">
                @csrf
                <input name="title" placeholder="Set title (e.g. Important Notes)" class="flex-1 rounded-xl border border-gray-700 bg-black bg-opacity-40 px-3 py-2 text-white font-semibold focus:ring-2 focus:ring-indigo-400" required />
                <button class="rounded-xl bg-indigo-500 px-4 py-2 text-white font-bold shadow hover:bg-indigo-700 transition">Create Set</button>
            </form>
            <h3 class="text-lg font-bold text-indigo-100 mb-4">Your Flashcard Sets</h3>
            <div class="grid gap-4">
                @forelse ($sets as $set)
                    <a class="rounded-xl border border-gray-700 bg-white bg-opacity-30 backdrop-blur-md p-4 shadow hover:bg-indigo-400 hover:bg-opacity-40 transition flex flex-col gap-2 animate-slide-in" href="{{ route('flashcards.globalShowSet', $set) }}">
                        <div class="font-bold text-lg text-indigo-200">{{ $set->title }}</div>
                        <div class="text-sm text-gray-300">{{ $set->cards_count }} cards</div>
                    </a>
                @empty
                    <div class="text-center text-gray-400">No flashcard sets yet. Create one above!</div>
                @endforelse
            </div>
        </div>
    </div>
    <style>
        @keyframes slide-in {
            from { transform: translateX(60px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .animate-slide-in {
            animation: slide-in 0.7s cubic-bezier(.68,-0.55,.27,1.55) both;
        }
    </style>
</x-layouts.app>


