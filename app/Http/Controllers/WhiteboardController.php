<?php

namespace App\Http\Controllers;

use App\Events\WhiteboardUpdated;
use App\Models\StudySession;
use App\Models\WhiteboardEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WhiteboardController extends Controller
{
    public function index(StudySession $session): JsonResponse
    {
        $this->authorize('view', $session->team);
        $events = WhiteboardEvent::where('study_session_id', $session->id)
            ->orderBy('id')
            ->get(['id','type','payload','user_id','created_at']);
        return response()->json($events);
    }

    public function store(Request $request, StudySession $session): JsonResponse
    {
        $this->authorize('view', $session->team);

        $validated = $request->validate([
            'type' => ['required', 'in:draw,erase,shape,text,clear,undo'],
            'payload' => ['nullable', 'array'],
        ]);

        $eventModel = WhiteboardEvent::create([
            'study_session_id' => $session->id,
            'user_id' => Auth::id(),
            'type' => $validated['type'],
            'payload' => $validated['payload'] ?? [],
        ]);

        event(new WhiteboardUpdated($eventModel));

        return response()->json(['ok' => true]);
    }
}


