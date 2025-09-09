<?php

namespace App\Http\Controllers;

use App\Events\PomodoroUpdated;
use App\Models\PomodoroSession;
use App\Models\StudySession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PomodoroController extends Controller
{
    public function start(Request $request, StudySession $session): RedirectResponse
    {
        $this->authorize('view', $session->team);
        $validated = $request->validate([
            'work_minutes' => ['nullable', 'integer', 'min:5', 'max:120'],
            'break_minutes' => ['nullable', 'integer', 'min:1', 'max:60'],
        ]);
        $pomodoro = PomodoroSession::create([
            'study_session_id' => $session->id,
            'started_by' => Auth::id(),
            'work_minutes' => $validated['work_minutes'] ?? 25,
            'break_minutes' => $validated['break_minutes'] ?? 5,
            'status' => 'running',
            'started_at' => now(),
        ]);
        event(new PomodoroUpdated($pomodoro));
        return back();
    }

    public function pause(StudySession $session, PomodoroSession $pomodoro): RedirectResponse
    {
        $this->authorize('view', $session->team);
        if ($pomodoro->study_session_id !== $session->id) abort(404);
        $pomodoro->update(['status' => 'paused', 'paused_at' => now()]);
        event(new PomodoroUpdated($pomodoro));
        return back();
    }

    public function resume(StudySession $session, PomodoroSession $pomodoro): RedirectResponse
    {
        $this->authorize('view', $session->team);
        if ($pomodoro->study_session_id !== $session->id) abort(404);
        $pomodoro->update(['status' => 'running']);
        event(new PomodoroUpdated($pomodoro));
        return back();
    }

    public function cancel(StudySession $session, PomodoroSession $pomodoro): RedirectResponse
    {
        $this->authorize('view', $session->team);
        if ($pomodoro->study_session_id !== $session->id) abort(404);
        $pomodoro->update(['status' => 'cancelled']);
        event(new PomodoroUpdated($pomodoro));
        return back();
    }
}


