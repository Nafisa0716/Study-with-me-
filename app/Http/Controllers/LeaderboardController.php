<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    public function index(Request $request)
    {
        $teamId = $request->user()->teams()->first()->id ?? null;
        $progress = $teamId ? \App\Models\TeamProgress::where('team_id', $teamId)->first() : null;
        $leaderboard = \App\Models\TeamProgress::orderByDesc('quizzes_completed')->take(10)->get();
        return view('leaderboard', compact('progress', 'leaderboard'));
    }
}
