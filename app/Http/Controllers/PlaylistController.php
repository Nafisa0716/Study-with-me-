<?php

namespace App\Http\Controllers;

use App\Models\PlaylistSong;
use App\Models\StudySession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlaylistController extends Controller
{
    public function store(Request $request, StudySession $session): RedirectResponse
    {
        $this->authorize('view', $session->team);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['nullable', 'string', 'max:255'],
            'url' => ['required', 'url'],
        ]);
        PlaylistSong::create($validated + [
            'study_session_id' => $session->id,
            'user_id' => Auth::id(),
        ]);
        return back()->with('status', 'Song added');
    }

    public function destroy(StudySession $session, PlaylistSong $song): RedirectResponse
    {
        $this->authorize('view', $session->team);
        if ($song->study_session_id !== $session->id) abort(404);
        $song->delete();
        return back()->with('status', 'Song removed');
    }
}


