@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-200 via-purple-200 to-pink-100">
    <div class="w-full max-w-3xl bg-white bg-opacity-80 rounded-2xl shadow-2xl p-10 backdrop-blur-lg">
        <h1 class="text-4xl font-extrabold text-indigo-700 mb-6 text-center">👥 Create a New Team</h1>
        <form method="post" action="{{ route('teams.store') }}" class="space-y-6">
            @csrf
            <div>
                <label class="block text-lg font-semibold text-indigo-700">Team Name</label>
                <input name="name" class="w-full rounded-xl border px-4 py-3 bg-indigo-50" required />
            </div>
            <div>
                <label class="block text-lg font-semibold text-indigo-700">Max Members (2-10)</label>
                <input type="number" name="max_members" min="2" max="10" class="w-full rounded-xl border px-4 py-3 bg-indigo-50" />
            </div>
            <div>
                <label class="block text-lg font-semibold text-indigo-700">Course Codes (comma separated)</label>
                <input name="course_codes" class="w-full rounded-xl border px-4 py-3 bg-indigo-50" />
            </div>
            <button class="w-full rounded-xl bg-indigo-500 text-white py-3 font-bold shadow hover:bg-indigo-700 transition flex items-center justify-center gap-2">
                <span>📚</span>
                <span>Create Team</span>
            </button>
        </form>
    </div>
</div>
<style>
    @keyframes slide-in {
        from { transform: translateY(40px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    .animate-slide-in {
        animation: slide-in 0.7s cubic-bezier(.68,-0.55,.27,1.55) both;
    }
</style>
@endsection

