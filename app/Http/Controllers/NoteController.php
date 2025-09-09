<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\StudySession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class NoteController extends Controller
{
    public function store(Request $request, StudySession $session): RedirectResponse
    {
        $this->authorize('view', $session->team);
        $validated = $request->validate([
            'type' => ['required', 'in:link,upload,text'],
            'content' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'max:5120'],
        ]);
        $filePath = null;
        if ($validated['type'] === 'upload' && $request->hasFile('file')) {
            $filePath = $request->file('file')->store('notes', 'public');
        }
        Note::create([
            'study_session_id' => $session->id,
            'user_id' => Auth::id(),
            'type' => $validated['type'],
            'content' => $validated['content'] ?? null,
            'file_path' => $filePath,
        ]);
        return back()->with('status', 'Note added');
    }

    public function destroy(StudySession $session, Note $note): RedirectResponse
    {
        $this->authorize('view', $session->team);
        if ($note->study_session_id !== $session->id) abort(404);
        if ($note->file_path) Storage::disk('public')->delete($note->file_path);
        $note->delete();
        return back()->with('status', 'Note removed');
    }
}


