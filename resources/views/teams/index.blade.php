@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-200 via-purple-200 to-pink-100">
    <div class="w-full max-w-4xl bg-white bg-opacity-80 rounded-2xl shadow-2xl p-10 backdrop-blur-lg">
        <h1 class="text-4xl font-extrabold text-indigo-700 mb-6 text-center">👥 Your Study Teams</h1>
        <p class="text-lg text-gray-600 mb-8 text-center">Create, join, and manage your study teams here.</p>
        <div class="flex justify-center mb-8">
            <a href="{{ route('teams.create') }}" class="bg-indigo-500 text-white px-6 py-2 rounded-xl shadow hover:bg-indigo-700 transition font-bold">+ Create New Team</a>
        </div>
        <div class="mb-8">
            <table class="w-full text-left rounded-xl overflow-hidden shadow">
                <thead class="bg-indigo-100">
                    <tr>
                        <th class="px-4 py-2">Team Name</th>
                        <th class="px-4 py-2">Members</th>
                        <th class="px-4 py-2">Owner</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($teams as $team)
                        <tr class="bg-white border-b hover:bg-indigo-50 transition">
                            <td class="px-6 py-4 font-bold text-indigo-700">{{ $team->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $team->owner->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $team->members->count() }} / {{ $team->max_members }}</td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ ($team->courses && $team->courses->count()) ? $team->courses->pluck('code')->join(', ') : '' }}
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('teams.show', $team->id) }}" class="bg-indigo-500 text-white px-4 py-2 rounded-xl font-bold shadow hover:bg-indigo-700 transition">View</a>
                                <form action="{{ route('teams.destroy', $team->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-xl font-bold shadow hover:bg-red-700 transition ml-2" onclick="return confirm('Are you sure you want to remove this team?')">Remove Team</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-gray-400 py-4">No teams found. Create one above!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="text-center text-lg font-bold text-indigo-700 mb-4">
            Total Teams: {{ $teams->total() }}
        </div>
        {{ $teams->links() }}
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
