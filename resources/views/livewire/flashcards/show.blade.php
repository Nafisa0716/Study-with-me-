<x-layouts.app :title="__('Flashcards - '.$set->title)">
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="min-h-screen flex items-center justify-center" style="background: linear-gradient(120deg, #18181b 0%, #27272a 60%, #a5b4fc 100%);">
            <div class="w-full max-w-2xl space-y-8 rounded-2xl shadow-2xl overflow-hidden bg-white bg-opacity-20 backdrop-blur-lg p-8">
                <a class="text-indigo-300 font-bold" href="{{ route('flashcards.globalIndex') }}">← Back</a>
                @if (session('status'))
                    <div class="rounded-xl bg-green-600 bg-opacity-30 px-4 py-2 text-green-100 font-bold shadow">{{ session('status') }}</div>
                @endif
                <form method="post" action="{{ route('flashcards.globalStoreCard', $set) }}" class="grid gap-3 mb-6">
                    @csrf
                    <textarea name="question" placeholder="Important topic or question" class="rounded-xl border border-gray-700 bg-black bg-opacity-40 px-3 py-2 text-white font-semibold focus:ring-2 focus:ring-indigo-400" required></textarea>
                    <textarea name="answer" placeholder="Answer or note" class="rounded-xl border border-gray-700 bg-black bg-opacity-40 px-3 py-2 text-white font-semibold focus:ring-2 focus:ring-indigo-400" required></textarea>
                    <button class="w-fit rounded-xl bg-indigo-500 px-4 py-2 text-white font-bold shadow hover:bg-indigo-700 transition">Add card</button>
                </form>
                <div id="cards" class="flex flex-col gap-6">
                    @forelse ($cards as $card)
                        <div class="rounded-xl border border-gray-700 bg-white bg-opacity-30 backdrop-blur-md p-6 shadow flex flex-col gap-2 animate-slide-in">
                            <div class="text-xs text-indigo-200 font-bold">Flashcard</div>
                            <div class="mt-2 font-bold text-lg text-indigo-100">{{ $card->question }}</div>
                            <details class="mt-2">
                                <summary class="cursor-pointer text-indigo-300 font-semibold">Reveal answer</summary>
                                <div class="mt-2 text-white font-semibold">{{ $card->answer }}</div>
                                <div class="mt-2 flex gap-2">
                                    <button type="button" onclick="markCard(this,true)" class="rounded-xl bg-green-600 px-3 py-1 text-white font-bold">Correct ✅</button>
                                    <button type="button" onclick="markCard(this,false)" class="rounded-xl bg-red-600 px-3 py-1 text-white font-bold">Wrong ❌</button>
                                </div>
                            </details>
                        </div>
                    @empty
                        <div class="text-center text-gray-400">No flashcards yet. Add one above!</div>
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
        <script>
            function markCard(btn, isCorrect){
                const parent = btn.closest('.rounded-xl');
                parent.classList.remove('bg-white','bg-opacity-30');
                parent.classList.add(isCorrect ? 'bg-green-600' : 'bg-red-600');
                parent.classList.add('bg-opacity-40');
            }
        </script>
    </div>
    <script>
        function markCard(btn, isCorrect){
            const parent = btn.closest('.rounded');
            parent.classList.remove('bg-white');
            parent.classList.add(isCorrect ? 'bg-green-50' : 'bg-red-50');
        }
    </script>
</x-layouts.app>


