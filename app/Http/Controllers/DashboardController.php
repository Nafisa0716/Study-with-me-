<?php

namespace App\Http\Controllers;

use App\Models\SessionPoint;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Returns chart data for dashboard
    public function chartData(): JsonResponse
    {
        $userId = Auth::id();
        $rows = SessionPoint::with('session.team')
            ->where('user_id', $userId)
            ->orderByDesc('points')
            ->limit(5)
            ->get();

        $labels = $rows->map(function ($r) {
            $team = optional($r->session)->team?->name ?: 'Team';
            return (optional($r->session)->topic ?: 'Session').' ('.$team.')';
        });
        $data = $rows->pluck('points');

        return response()->json([
            'labels' => $labels,
            'data' => $data,
        ]);
    }

    // Returns sample JSON data
    public function jsonData(): JsonResponse
    {
        return response()->json([
            'users' => 10,
            'teams' => 5,
            'sessions' => 12,
        ]);
    }
}


