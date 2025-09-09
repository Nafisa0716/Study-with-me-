@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center" style="background: linear-gradient(120deg, #18181b 0%, #27272a 60%, #a5b4fc 100%);">
	<div class="w-full max-w-4xl flex flex-col md:flex-row rounded-2xl shadow-2xl overflow-hidden bg-white bg-opacity-20 backdrop-blur-lg">
		<!-- Left Card -->
		<div class="w-full md:w-1/2 p-10 flex flex-col justify-center bg-black bg-opacity-80">
			<h2 class="text-2xl font-bold text-white mb-4">Study With Me</h2>
			<p class="text-gray-300 mb-8">Create or join study teams, chat in real-time, collaborate on a whiteboard, practice flashcards and quizzes, share notes, listen to study music, and use a Pomodoro timer together.</p>
			<div class="flex gap-4 mb-8">
				<a href="{{ route('login') }}" class="bg-gray-900 text-white px-6 py-2 rounded-lg shadow font-bold">Log in</a>
				<a href="{{ route('register') }}" class="bg-indigo-400 text-white px-6 py-2 rounded-lg shadow font-bold">Sign up</a>
			</div>
			<!-- Quick Actions -->
            <div class="grid grid-cols-1 gap-4 max-w-2xl mx-auto">
                <a href="{{ route('teams.create') }}" class="flex items-center gap-3 bg-white bg-opacity-30 backdrop-blur-md border border-gray-700 rounded-xl px-6 py-4 shadow hover:bg-opacity-50 transition w-full">
                    <span class="text-2xl">👥</span>
                    <span class="font-bold text-gray-900 text-lg flex-1 text-center">Create or join a group to study together</span>
                </a>
                <a href="{{ route('quizzes.create', ['team' => $team?->id ?? 1]) }}" class="flex items-center gap-3 bg-white bg-opacity-30 backdrop-blur-md border border-gray-700 rounded-xl px-6 py-4 shadow hover:bg-opacity-50 transition w-full">
                    <span class="text-2xl">📝</span>
                    <span class="font-bold text-gray-900 text-lg flex-1 text-center">Create and take quizzes for practice</span>
                </a>
                <!-- Team Progress & Leaderboard option removed -->
                <!-- Shared Study Calendar option removed -->
            </div>
		</div>
		<!-- Right Card -->
		<div class="w-full md:w-1/2 flex flex-col items-center justify-center p-10" style="background: radial-gradient(circle at 60% 40%, #a5b4fc 0%, #f1f5f9 100%);">
			<div class="text-4xl mb-6 flex gap-2">
				<span>📚</span><span>🎧</span><span>📝</span><span>🐱</span>
			</div>
			<p class="text-gray-700 text-lg text-center">Study, chat, draw, and focus together</p>
		</div>
	</div>
</div>

<!-- Thick Black Banner Decoration with Logo -->
<div class="w-full h-48 flex items-center justify-center bg-gradient-to-r from-gray-900 via-gray-800 to-indigo-900 rounded-xl mb-8 relative shadow-2xl border-b-4 border-indigo-300">
    <div class="flex flex-col items-center justify-center w-full">
        <div class="flex items-center gap-4 mb-4">
            <img src="/images/studywithme-logo.png" alt="Study With Me Logo" class="h-16 w-16 rounded-full shadow-lg border-2 border-yellow-300 bg-white" />
            <span class="text-4xl font-extrabold text-yellow-200 font-serif tracking-wide" style="text-shadow: 0 2px 16px #fbbf24, 0 0 24px #fff;">Study With Me</span>
        </div>
        <div class="text-lg text-indigo-200 font-serif italic">Collaborate, Focus, Achieve</div>
    </div>
</div>

<!-- Top AI Study Tip Banner (fixed at top) -->
<div class="w-full h-20 flex items-center justify-center bg-gradient-to-r from-yellow-200 via-yellow-100 to-indigo-100 rounded-b-xl shadow-lg fixed top-0 left-0 z-50 border-b-4 border-indigo-300" style="margin: 0;">
    <span class="text-3xl mr-3">💡</span>
    <span class="text-xl font-bold text-indigo-700 mr-3 font-serif">Study Tip for Today:</span>
    <span id="studyTip" class="text-lg font-medium text-gray-800 font-serif">Break your study sessions into short, focused intervals for better retention.</span>
</div>
<div style="height: 80px;"></div>
<!-- Classy Decorative Section -->
<div class="w-full flex flex-col items-center justify-center py-10 bg-gradient-to-br from-indigo-50 via-white to-indigo-100 rounded-2xl shadow-xl border border-indigo-200 mb-10">
    <div class="text-5xl font-extrabold text-indigo-400 mb-4 animate-fade-in-up" style="font-family: 'Playfair Display', serif; letter-spacing:2px;">Welcome to Your Study Space</div>
    <div class="flex gap-6 mb-6">
        <span class="text-3xl">📚</span>
        <span class="text-3xl">📝</span>
        <span class="text-3xl">🎧</span>
        <span class="text-3xl">💬</span>
        <span class="text-3xl">🌟</span>
    </div>
    <div class="text-xl text-indigo-700 font-serif mb-4">Collaborate, learn, and grow together in a beautiful, focused environment.</div>
    <div class="w-full max-w-2xl text-center text-gray-500 italic font-light">"The future belongs to those who believe in the beauty of their dreams."</div>
</div>

<!-- Top Black Banner with Motivational Quote -->
<div class="w-full h-48 flex items-center justify-center bg-gradient-to-r from-gray-900 via-gray-800 to-indigo-900 rounded-xl mb-8 relative" style="position: relative; z-index: 10; overflow: hidden;">
    <span id="motivationalQuote" class="text-5xl font-extrabold text-yellow-300 font-serif animate-pulse" style="letter-spacing:2px; text-shadow: 0 2px 16px #fbbf24, 0 0 24px #fff, 2px 2px 8px #222; font-family: 'Playfair Display', 'Cormorant Garamond', serif; filter: drop-shadow(0 0 8px #fbbf24);">
    </span>
</div>

<!-- Classy Top Bar Decoration -->
<div class="w-full h-6 flex items-center justify-center bg-gradient-to-r from-indigo-900 via-indigo-400 to-indigo-900 shadow-lg border-b-2 border-indigo-300">
    <div class="flex gap-2 text-xl text-yellow-200 font-serif tracking-wide animate-fade-in-up">
        <span>★</span>
        <span>Focus</span>
        <span>•</span>
        <span>Collaborate</span>
        <span>•</span>
        <span>Achieve</span>
        <span>★</span>
    </div>
</div>

<div style="height: 48px;"></div>
<!-- Classy Bottom Bar Decoration -->
<div class="w-full h-6 flex items-center justify-center bg-gradient-to-r from-indigo-900 via-indigo-400 to-indigo-900 shadow-lg border-t-2 border-indigo-300 fixed bottom-0 left-0 z-40">
    <div class="flex gap-2 text-xl text-yellow-200 font-serif tracking-wide animate-fade-in-up">
        <span>★</span>
        <span>Keep Going</span>
        <span>•</span>
        <span>Stay Inspired</span>
        <span>•</span>
        <span>Grow</span>
        <span>★</span>
    </div>
</div>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&display=swap');
.animate-fade-in-up {
  animation: fade-in-up 0.8s cubic-bezier(.68,-0.55,.27,1.55) both;
}
@keyframes fade-in-up {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
<script>
	// Motivational quotes shuffle
	const quotes = [
		"Success is not for the lazy.",
		"Push yourself, because no one else will do it for you.",
		"Dream big. Work hard. Stay focused.",
		"Great things never come from comfort zones.",
		"Don't watch the clock; do what it does. Keep going.",
		"Your only limit is your mind."
	];
	let quoteIndex = 0;
	function showRandomQuote() {
		const quoteEl = document.getElementById('motivationalQuote');
		if (quoteEl) {
			quoteEl.textContent = quotes[quoteIndex];
			quoteIndex = (quoteIndex + 1) % quotes.length;
		}
	}
	document.addEventListener('DOMContentLoaded', function() {
		showRandomQuote();
		setInterval(showRandomQuote, 7000);
	});

	const studyTips = [
    "Break your study sessions into short, focused intervals for better retention.",
    "Teach what you learn to someone else to reinforce your understanding.",
    "Use active recall and spaced repetition for long-term memory.",
    "Eliminate distractions and create a dedicated study space.",
    "Summarize notes in your own words to deepen comprehension.",
    "Set specific goals for each study session to stay motivated.",
    "Take regular breaks to refresh your mind and avoid burnout.",
    "Practice with past papers and quizzes to test your knowledge.",
    "Stay hydrated and get enough sleep for optimal brain function.",
    "Review material within 24 hours to boost memory retention."
];
function showRandomTip() {
    const tip = studyTips[Math.floor(Math.random() * studyTips.length)];
    document.getElementById('studyTip').textContent = tip;
}
document.addEventListener('DOMContentLoaded', function() {
    showRandomTip();
    setInterval(showRandomTip, 12000);
});
</script>
@endsection
















