<?php

namespace App\Http\Controllers;

use App\Models\Availability;
use App\Models\Course;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(): View
    {
        $teams = Team::with('owner', 'members')->latest()->paginate(10);
        return view('teams.index', compact('teams'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'max_members' => ['nullable', 'integer', 'min:2', 'max:10'],
            'course_codes' => ['nullable', 'string'],
        ]);

        $team = Team::create([
            'name' => $validated['name'],
            'owner_id' => Auth::id(),
            'max_members' => $validated['max_members'] ?? 10,
        ]);

        $team->members()->attach(Auth::id());

        if (!empty($validated['course_codes'])) {
            $codes = array_map('trim', explode(',', $validated['course_codes']));
            $courseIds = Course::whereIn('code', $codes)->pluck('id');
            Auth::user()->courses()->syncWithoutDetaching($courseIds);
        }

        // ✅ redirect to show page with cool status
        return redirect()
            ->route('teams.show', $team)
            ->with('status', '🚀 Creating the group...');
    }

    public function addAvailability(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'slots' => ['required', 'array', 'min:1'],
            'slots.*.day_of_week' => ['required', 'in:sun,mon,tue,wed,thu,fri,sat'],
            'slots.*.start_time' => ['required', 'date_format:H:i'],
            'slots.*.end_time' => ['required', 'date_format:H:i', 'after:slots.*.start_time'],
        ]);

        foreach ($validated['slots'] as $slot) {
            Availability::create([
                'user_id' => Auth::id(),
                'day_of_week' => $slot['day_of_week'],
                'start_time' => $slot['start_time'],
                'end_time' => $slot['end_time'],
            ]);
        }

        return back()->with('status', 'Availability saved');
    }

    public function suggestMatches(Request $request): View
    {
        $user = Auth::user();
        $courseIds = $user->courses()->pluck('courses.id');

        $matches = User::whereKeyNot($user->id)
            ->whereHas('courses', function ($q) use ($courseIds) {
                $q->whereIn('courses.id', $courseIds);
            })
            ->whereHas('availabilities', function ($q) use ($user) {
                $q->whereIn('day_of_week', $user->availabilities()->pluck('day_of_week'));
            })
            ->with(['courses', 'availabilities'])
            ->limit(20)
            ->get();

        return view('livewire.teams.matches', compact('matches'));
    }

    public function create(): View
    {
        return view('teams.create');
    }

    public function show(Team $team): View
    {
        $team->load('owner', 'members');
        // Defensive: If courses relation is missing, set empty collection
        if (!method_exists($team, 'courses') || $team->courses === null) {
            $team->courses = collect();
        } else {
            $team->load('courses');
        }
        return view('teams.show', compact('team'));
    }

    public function destroy(Team $team): RedirectResponse
    {
        // Optionally, check if the user is authorized to delete
        $team->delete();
        return redirect()->route('teams.index')->with('status', 'Team removed successfully!');
    }
}




