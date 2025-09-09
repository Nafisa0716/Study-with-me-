@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 rounded-2xl shadow-2xl p-10 border-4 border-gray-800 relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none">
        <svg width="100%" height="100%" class="absolute top-0 left-0" style="opacity:0.08;z-index:0">
            <defs>
                <pattern id="dots" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                    <circle cx="10" cy="10" r="2" fill="#6366f1" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#dots)" />
        </svg>
    </div>
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-extrabold text-gray-100 tracking-tight">Quiz: {{ $quiz->title }}</h1>
        <button id="startBattle" class="bg-pink-500 text-white px-6 py-3 rounded-xl font-bold shadow hover:bg-pink-700 transition flex items-center gap-2">
            <span>⚔️</span> <span>Start Live Battle</span>
        </button>
    </div>
    <div class="flex items-center gap-4 mb-6">
        <span class="text-lg font-bold text-yellow-300">⏰ Time Left:</span>
        <span id="quizTimer" class="text-2xl font-extrabold text-yellow-400 font-mono">05:00</span>
    </div>
    <form id="quiz-form" class="space-y-10">
        @csrf
        @foreach($questions as $q)
            <div class="mb-2 p-8 border-2 border-gray-700 rounded-xl shadow-lg bg-gray-800">
                <p class="font-bold text-xl mb-6 text-indigo-300">{{ $q->question }}</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($q->options as $i => $opt)
                        <label class="flex items-center space-x-4 cursor-pointer w-full">
                            <input type="radio"
                                   name="answers[{{ $q->id }}]"
                                   value="{{ $i }}"
                                   class="answer-radio"
                                   data-correct="{{ $q->correct_index }}"
                                   data-question="{{ $q->id }}">
                            <span class="answer-option w-full px-6 py-3 border-2 border-gray-700 rounded-lg bg-gray-900 hover:bg-indigo-900 transition font-semibold text-gray-100">
                                {{ $opt }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach
        <div class="w-full flex justify-center mt-8">
            <button type="submit"
                class="bg-gradient-to-r from-indigo-500 via-purple-600 to-blue-500 text-yellow-300 font-extrabold text-2xl px-10 py-4 rounded-full shadow-lg hover:scale-110 transition">
                Submit
            </button>
        </div>
    </form>
    <!-- Score display -->
    <div id="score-box" class="mt-10 p-8 rounded-lg shadow bg-white text-2xl font-extrabold text-center border-4 border-green-400 text-green-700"></div>
    <!-- Quiz History -->
    <div id="quiz-history" class="mt-10 p-8 rounded-lg shadow bg-indigo-50 text-lg font-semibold text-center border-4 border-indigo-300 text-indigo-700">
        <h3 class="text-xl font-bold mb-4">📊 Your Quiz History</h3>
        <div id="history-list"></div>
    </div>
    <!-- Confetti Animation -->
    <div id="confetti" style="position:fixed;top:0;left:0;width:100vw;height:100vh;pointer-events:none;z-index:999;display:none;"></div>
</div>
<script>
// ✅ Simple buzzer/ding using Web Audio API
function playSound(type = 'ding') {
    const ctx = new (window.AudioContext || window.webkitAudioContext)();
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    osc.connect(gain);
    gain.connect(ctx.destination);

    if (type === 'ding') {
        osc.frequency.value = 880; // Higher pitch
    } else {
        osc.frequency.value = 220; // Low buzzer
    }

    osc.type = 'sine';
    osc.start();
    osc.stop(ctx.currentTime + 0.3);
}

// ✅ Handle answer selection (instant feedback)
document.querySelectorAll('.answer-radio').forEach(radio => {
    radio.addEventListener('change', function() {
        const questionId = this.dataset.question;
        const correct = parseInt(this.dataset.correct);

        // Lock options
        document.querySelectorAll(`input[data-question="${questionId}"]`).forEach(r => {
            r.disabled = true;
            r.parentElement.querySelector('.answer-option').classList.add('opacity-60');
        });

        const optionBox = this.parentElement.querySelector('.answer-option');

        if (parseInt(this.value) === correct) {
            optionBox.classList.add('bg-green-200', 'border-green-500');
            playSound('ding');
        } else {
            optionBox.classList.add('bg-red-200', 'border-red-500');
            playSound('buzz');
        }
    });
});

// Timer logic
let timer = 300;
let timerInterval;
function updateTimerDisplay() {
    const min = String(Math.floor(timer / 60)).padStart(2, '0');
    const sec = String(timer % 60).padStart(2, '0');
    document.getElementById('quizTimer').textContent = `${min}:${sec}`;
}
function startTimer() {
    clearInterval(timerInterval);
    timerInterval = setInterval(() => {
        if (timer > 0) {
            timer--;
            updateTimerDisplay();
        } else {
            clearInterval(timerInterval);
            document.getElementById('quiz-form').submit();
        }
    }, 1000);
}
document.addEventListener('DOMContentLoaded', () => {
    updateTimerDisplay();
    startTimer();
});

// Confetti animation
function showConfetti() {
    const confetti = document.getElementById('confetti');
    confetti.style.display = 'block';
    confetti.innerHTML = '';
    for (let i = 0; i < 80; i++) {
        const div = document.createElement('div');
        div.style.position = 'absolute';
        div.style.left = Math.random() * 100 + 'vw';
        div.style.top = Math.random() * 100 + 'vh';
        div.style.width = '12px';
        div.style.height = '12px';
        div.style.background = `hsl(${Math.random()*360},80%,60%)`;
        div.style.borderRadius = '50%';
        div.style.opacity = 0.8;
        div.style.transform = `translateY(-100vh)`;
        div.style.transition = 'transform 1.5s cubic-bezier(.68,-0.55,.27,1.55)';
        confetti.appendChild(div);
        setTimeout(() => {
            div.style.transform = `translateY(0)`;
        }, 100);
    }
    setTimeout(() => { confetti.style.display = 'none'; }, 2000);
}

// Quiz history (demo, replace with AJAX)
let history = [];
function renderHistory() {
    const list = document.getElementById('history-list');
    list.innerHTML = '';
    history.forEach((h, i) => {
        list.innerHTML += `<div class='mb-2'>Attempt ${i+1}: <span class='font-bold text-green-700'>${h.score}</span> / <span>${h.total}</span></div>`;
    });
}

// Update score display and history
function showScore(correct, total) {
    let scoreBox = document.getElementById('score-box');
    scoreBox.style.display = 'block';
    scoreBox.innerHTML = `🏆 You scored <span class="text-green-700">${correct}</span> / ${total}`;
    showConfetti();
    history.push({score: correct, total: total});
    renderHistory();
}

// ✅ Submit quiz via AJAX
document.getElementById('quiz-form').addEventListener('submit', function(e) {
    e.preventDefault();
    clearInterval(timerInterval); // Stop timer on submit
    const formData = new FormData(this);
    fetch("{{ route('quizzes.submit', ['team' => $team->id, 'quiz' => $quiz->id]) }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
    })
    .then(res => res.text())
    .then(() => {
        let total = Number("{{ $questions->count() }}");
        let correct = document.querySelectorAll('.bg-green-200').length;
        showScore(correct, total);
    });
});
</script>
@endsection

