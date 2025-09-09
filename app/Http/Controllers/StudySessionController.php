<?php

namespace App\Http\Controllers;

use App\Models\StudySession;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudySessionController extends Controller
{
    public function index(Team $team): View
    {
        $this->authorize('view', $team);
        $sessions = $team->sessions()->with('participants')->latest()->paginate(10);
        return view('livewire.sessions.index', compact('team', 'sessions'));
    }

    public function store(Request $request, Team $team): RedirectResponse
    {
        $this->authorize('update', $team);

        $validated = $request->validate([
            'topic' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        $session = $team->sessions()->create($validated);
        $session->participants()->attach(Auth::id());

        return back()->with('status', 'Session created');
    }
}


