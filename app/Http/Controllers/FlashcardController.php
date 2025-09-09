<?php
namespace App\Http\Controllers;

use App\Models\Flashcard;
use App\Models\FlashcardSet;
use App\Models\Team;
use App\Models\SessionPoint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class FlashcardController extends Controller
{
    /**
     * Show global flashcard sets (no team required).
     */
    public function globalIndex(): View
    {
        $sets = FlashcardSet::whereNull('team_id')->withCount('cards')->latest()->get();
        return view('livewire.flashcards.index', [
            'team' => null,
            'sets' => $sets
        ]);
    }

    /**
     * Store a global flashcard set (no team required).
     */
    public function globalStoreSet(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);
        FlashcardSet::create(['title' => $validated['title']]);
        return back()->with('status', 'Flashcard set created');
    }

    /**
     * Show a global flashcard set and its cards.
     */
    public function globalShowSet(FlashcardSet $set): View
    {
        abort_unless($set->team_id === null, 404);
        $cards = $set->cards()->latest()->get();
        return view('livewire.flashcards.show', [
            'team' => null,
            'set' => $set,
            'cards' => $cards
        ]);
    }

    /**
     * Store a card in a global flashcard set.
     */
    public function globalStoreCard(Request $request, FlashcardSet $set): RedirectResponse
    {
        abort_unless($set->team_id === null, 404);
        $validated = $request->validate([
            'question' => ['required', 'string'],
            'answer' => ['required', 'string'],
        ]);
        Flashcard::create(['flashcard_set_id' => $set->id] + $validated);
        return back()->with('status', 'Card added');
    }

    // ...existing code...
    /**
     * Show the dedicated create flashcard page (no team required).
     */
    public function create(): View
    {
        $sets = FlashcardSet::whereNull('team_id')->withCount('cards')->latest()->get();
        return view('flashcards.create', [
            'sets' => $sets
        ]);
    }
    public function index(Team $team): View
    {
        $sets = FlashcardSet::withCount('cards')->where('team_id', $team->id)->latest()->get();
        return view('livewire.flashcards.index', compact('team', 'sets'));
    }

    public function storeSet(Request $request, Team $team): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);
        FlashcardSet::create(['team_id' => $team->id, 'title' => $validated['title']]);
        return back()->with('status', 'Flashcard set created');
    }

    public function showSet(Team $team, FlashcardSet $set): View
    {
        abort_unless($set->team_id === $team->id, 404);
        $cards = $set->cards()->latest()->get();
        return view('livewire.flashcards.show', compact('team', 'set', 'cards'));
    }

    public function storeCard(Request $request, Team $team, FlashcardSet $set): RedirectResponse
    {
        abort_unless($set->team_id === $team->id, 404);
        $validated = $request->validate([
            'question' => ['required', 'string'],
            'answer' => ['required', 'string'],
        ]);
        Flashcard::create(['flashcard_set_id' => $set->id] + $validated);
        // Award small contribution point
        SessionPoint::updateOrCreate([
            'study_session_id' => optional($team->sessions()->latest()->first())->id,
            'user_id' => $request->user()->id,
        ], [
            'points' => DB::raw('points + 1'),
        ]);
        return back()->with('status', 'Card added');
    }
}


