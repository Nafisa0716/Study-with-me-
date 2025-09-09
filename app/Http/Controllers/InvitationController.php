<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvitationController extends Controller
{
    public function send(Request $request, Team $team): RedirectResponse
    {
        $this->authorize('update', $team);

        $validated = $request->validate([
            'recipient_id' => ['required', 'exists:users,id'],
        ]);

        Invitation::firstOrCreate([
            'team_id' => $team->id,
            'sender_id' => Auth::id(),
            'recipient_id' => $validated['recipient_id'],
        ]);

        return back()->with('status', 'Invitation sent');
    }

    public function respond(Request $request, Invitation $invitation): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:accepted,declined'],
        ]);

        if ($invitation->recipient_id !== Auth::id()) {
            abort(403);
        }

        $invitation->update(['status' => $validated['decision']]);

        if ($validated['decision'] === 'accepted') {
            $invitation->team->members()->syncWithoutDetaching([$invitation->recipient_id]);
            // Auto-create a study session if none exists
            if (!$invitation->team->sessions()->exists()) {
                $invitation->team->sessions()->create([
                    'topic' => 'New Study Session',
                    'starts_at' => now(),
                    'ends_at' => now()->addHours(2),
                ])->participants()->attach([$invitation->recipient_id, $invitation->sender_id]);
            }
        }

        return back()->with('status', 'Invitation '.$validated['decision']);
    }
}


