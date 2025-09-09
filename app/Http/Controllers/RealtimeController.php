<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\MessageSent;
use App\Events\WhiteboardUpdated;

class RealtimeController extends Controller
{
    // ✅ Send chat message
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
            'user' => 'required|string',
        ]);

        broadcast(new MessageSent($request->user, $request->message))->toOthers();

        return response()->json(['status' => 'Message sent!']);
    }

    // ✅ Send whiteboard drawing data
    public function draw(Request $request)
    {
        $request->validate([
            'x' => 'required|numeric',
            'y' => 'required|numeric',
            'color' => 'required|string',
        ]);

        broadcast(new WhiteboardUpdated($request->x, $request->y, $request->color))->toOthers();

        return response()->json(['status' => 'Drawing sent!']);
    }

    // Get chat history for a team
    public function chatHistory($teamId)
    {
        $messages = \App\Models\ChatMessage::whereHas('session', function($q) use ($teamId) {
            $q->where('team_id', $teamId);
        })->with('user')->orderBy('created_at')->get();

        $history = $messages->map(function($msg) {
            return [
                'user' => $msg->user->name,
                'message' => $msg->message,
                'created_at' => $msg->created_at->toDateTimeString(),
            ];
        });

        return response()->json($history);
    }
}

