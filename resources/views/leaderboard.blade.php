@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow-lg p-8">
    <h1 class="text-3xl font-bold text-indigo-700 mb-6">🏆 Team Progress & Leaderboard</h1>
    <div class="mb-8">
        <h2 class="text-xl font-semibold text-green-700 mb-2">Your Team Progress</h2>
        <div class="p-4 bg-green-50 border-l-4 border-green-400 rounded mb-4 text-lg">
            @if($progress)
                <div class="mb-2">Quizzes Completed: <span class="font-bold">{{ $progress->quizzes_completed }}</span></div>
                <div class="mb-2">Notes Shared: <span class="font-bold">{{ $progress->notes_shared }}</span></div>
                <div class="mb-2">Pomodoro Sessions: <span class="font-bold">{{ $progress->pomodoro_sessions }}</span></div>
                <div class="mb-2">Badges: <span class="font-bold">{{ $progress->badges ?? 'None yet' }}</span></div>
            @else
                <div>No progress data yet.</div>
            @endif
        </div>
        <h2 class="text-xl font-semibold text-purple-700 mb-2">Leaderboard</h2>
        <div class="p-4 bg-purple-50 border-l-4 border-purple-400 rounded mb-4 text-lg">
            @if($leaderboard->count())
                <table class="w-full text-left">
                    <thead>
                        <tr>
                            <th class="py-2 px-4">Team</th>
                            <th class="py-2 px-4">Quizzes</th>
                            <th class="py-2 px-4">Notes</th>
                            <th class="py-2 px-4">Pomodoros</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leaderboard as $entry)
                            <tr>
                                <td class="py-2 px-4">{{ $entry->team->name ?? 'Team' }}</td>
                                <td class="py-2 px-4">{{ $entry->quizzes_completed }}</td>
                                <td class="py-2 px-4">{{ $entry->notes_shared }}</td>
                                <td class="py-2 px-4">{{ $entry->pomodoro_sessions }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div>No leaderboard data yet.</div>
            @endif
        </div>
    </div>
</div>
@endsection
