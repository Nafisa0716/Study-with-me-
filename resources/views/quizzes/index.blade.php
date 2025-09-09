@extends('layouts.app')

@section('content')
<div class="relative rounded-2xl shadow-2xl p-10 border-4 border-gray-900 overflow-hidden min-h-screen" style="background: #e5e7eb;">
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-8 relative z-10">
        <div class="bg-white border-4 border-blue-400 rounded-lg px-8 py-6 shadow-xl w-full max-w-xs flex items-center justify-center">
            <h1 class="text-4xl font-extrabold text-blue-600 tracking-tight text-center">Quizzes</h1>
        </div>
        <a href="{{ route('quizzes.create', ['team' => $team->id]) }}"
           class="bg-white border-4 border-pink-400 text-pink-600 px-8 py-4 rounded-lg shadow-xl hover:scale-105 transition font-extrabold text-xl w-full max-w-xs text-center flex items-center justify-center">
            <span class="mr-2">+ New Quiz</span>
        </a>
    </div>

    @if ($quizzes->isEmpty())
        <div class="text-center py-10">
            <p class="text-2xl text-white font-bold animate-pulse">No quizzes yet. Create one to get started!</p>
        </div>
    @else
        <div class="mb-8 flex justify-end">
            <div class="bg-white border-4 border-yellow-400 text-yellow-600 px-8 py-5 rounded-lg shadow-xl font-extrabold text-2xl animate-bounce w-full max-w-xs text-center flex items-center justify-center" id="quiz-counter">
                Total Quizzes: <span id="quiz-count">{{ $quizzes->count() }}</span>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach ($quizzes as $quiz)
                <div class="flex justify-center">
                    <div class="w-full max-w-xs transform transition-transform duration-500 hover:scale-105 hover:-translate-y-2 hover:shadow-2xl p-8 border-4 border-gray-400 rounded-lg bg-white flex flex-col justify-between items-center min-h-[220px] shadow-2xl">
                        <div class="w-full mb-6 flex justify-center">
                            <div class="px-4 py-3 bg-blue-100 rounded-lg border-4 border-blue-400 shadow-lg text-center w-full">
                                <span class="font-extrabold text-2xl text-blue-700">{{ $quiz->title }}</span>
                            </div>
                        </div>
                        <div class="w-full mb-8 flex justify-center">
                            <div class="px-4 py-2 bg-yellow-100 rounded-lg border-4 border-yellow-400 shadow-lg text-center w-full">
                                <span class="text-yellow-700 font-extrabold text-lg">{{ $quiz->questions_count }} questions</span>
                            </div>
                        </div>
                        <div class="w-full flex justify-center">
                            <a href="{{ route('quizzes.show', [$team->id, $quiz->id]) }}"
                               class="w-full px-6 py-3 bg-green-400 text-white rounded-lg shadow-xl hover:scale-110 transition font-extrabold text-lg border-4 border-green-400 text-center flex items-center justify-center gap-2">
                                <span>📝</span> <span class="ml-2 text-xl font-extrabold text-green-900 drop-shadow">Take Quiz</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <script>
        // Fun feature: animated quiz counter
        let count = 0;
        const target = Number("{{ $quizzes->count() }}");
        const el = document.getElementById('quiz-count');
        function animateCount() {
            if (count < target) {
                count++;
                el.textContent = count;
                setTimeout(animateCount, 80);
            }
        }
        animateCount();
        </script>
    @endif
</div>
@endsection



