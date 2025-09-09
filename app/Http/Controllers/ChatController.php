<?php

namespace App\Http\Controllers;

use App\Events\ChatMessageSent;
use App\Models\ChatMessage;
use App\Models\StudySession;
use App\Models\SessionPoint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function store(Request $request, StudySession $session): RedirectResponse
    {
        $this->authorize('view', $session->team);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'theme' => ['nullable', 'in:classic,space,candy'],
        ]);

        $message = ChatMessage::create([
            'study_session_id' => $session->id,
            'user_id' => Auth::id(),
            'message' => $validated['message'],
            'theme' => $validated['theme'] ?? 'classic',
        ]);

        SessionPoint::updateOrCreate([
            'study_session_id' => $session->id,
            'user_id' => Auth::id(),
        ], [
            'points' => \DB::raw('points + 1'),
        ]);

        event(new ChatMessageSent($message));

        return back();
    }
}
