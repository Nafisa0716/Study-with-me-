<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\StudySessionController;
use App\Http\Controllers\FlashcardController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\WhiteboardController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\PomodoroController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RealtimeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = Auth::user();
    $team = $user?->teams()->first();
    return view('dashboard', compact('team'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Dashboard JSON data route
Route::get('/dashboard/json', [DashboardController::class, 'jsonData'])
    ->middleware(['auth'])
    ->name('dashboard.json');

Route::get('/coach', function() {
    return view('coach');
})->middleware(['auth'])->name('coach');

Route::middleware(['auth'])->group(function () {

    // Teams
    Route::get('/teams', [TeamController::class, 'index'])->name('teams.index');
    Route::get('/teams/create', [TeamController::class, 'create'])->name('teams.create'); 
    Route::post('/teams', [TeamController::class, 'store'])->name('teams.store');
    Route::post('/availability', [TeamController::class, 'addAvailability'])->name('teams.addAvailability');
    Route::get('/teams/matches', [TeamController::class, 'suggestMatches'])->name('teams.matches');
    Route::get('/teams/{team}', [TeamController::class, 'show'])->name('teams.show');
    Route::delete('/teams/{team}', [TeamController::class, 'destroy'])->name('teams.destroy');

    // Team sessions
    Route::get('/teams/{team}/sessions', [StudySessionController::class, 'index'])->name('teams.sessions.index');
    Route::post('/teams/{team}/sessions', [StudySessionController::class, 'store'])->name('teams.sessions.store');

    // Session actions
    Route::post('/sessions/{session}/messages', [ChatController::class, 'store'])->name('sessions.messages.store');
    Route::post('/sessions/{session}/notes', [NoteController::class, 'store'])->name('sessions.notes.store');
    Route::delete('/sessions/{session}/notes/{note}', [NoteController::class, 'destroy'])->name('sessions.notes.destroy');

    Route::post('/sessions/{session}/playlist', [PlaylistController::class, 'store'])->name('sessions.playlist.store');
    Route::delete('/sessions/{session}/playlist/{song}', [PlaylistController::class, 'destroy'])->name('sessions.playlist.destroy');

    Route::post('/sessions/{session}/pomodoro/start', [PomodoroController::class, 'start'])->name('sessions.pomodoro.start');
    Route::post('/sessions/{session}/pomodoro/{pomodoro}/pause', [PomodoroController::class, 'pause'])->name('sessions.pomodoro.pause');
    Route::post('/sessions/{session}/pomodoro/{pomodoro}/resume', [PomodoroController::class, 'resume'])->name('sessions.pomodoro.resume');
    Route::post('/sessions/{session}/pomodoro/{pomodoro}/cancel', [PomodoroController::class, 'cancel'])->name('sessions.pomodoro.cancel');

    Route::get('/sessions/{session}/whiteboard', [WhiteboardController::class, 'index'])->name('sessions.whiteboard.index');
    Route::post('/sessions/{session}/whiteboard', [WhiteboardController::class, 'store'])->name('sessions.whiteboard.store');

    // Flashcards (team)
    Route::get('/teams/{team}/flashcards', [FlashcardController::class, 'index'])->name('flashcards.index');
    Route::post('/teams/{team}/flashcards/sets', [FlashcardController::class, 'storeSet'])->name('flashcards.storeSet');
    Route::get('/teams/{team}/flashcards/{set}', [FlashcardController::class, 'showSet'])->name('flashcards.show');
    Route::post('/teams/{team}/flashcards/{set}/cards', [FlashcardController::class, 'storeCard'])->name('flashcards.storeCard');

    // Flashcards (global)
        Route::get('/flashcards/set/{set}', [FlashcardController::class, 'globalShowSet'])->name('flashcards.globalShowSet');
    Route::post('/teams/{team}/quizzes', [QuizController::class, 'store'])->name('quizzes.store');
        // Quizzes create route for dashboard quick action
        Route::get('/teams/{team}/quizzes/create', [QuizController::class, 'create'])->name('quizzes.create');
    Route::get('/teams/{team}/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::post('/teams/{team}/quizzes/{quiz}/questions', [QuizController::class, 'addQuestion'])->name('quizzes.addQuestion');
    Route::post('/teams/{team}/quizzes/{quiz}/submit', [QuizController::class, 'submit'])->name('quizzes.submit');
        // Quizzes index route for navigation and dashboard
        Route::get('/teams/{team}/quizzes', [QuizController::class, 'index'])->name('quizzes.index');

    // Live Quiz Battle routes
    Route::post('/teams/{team}/quizzes/{quiz}/battle/start', [QuizController::class, 'startBattle'])->name('quizzes.battle.start');
    Route::post('/teams/{team}/quizzes/{quiz}/battle/answer', [QuizController::class, 'submitBattleAnswer'])->name('quizzes.battle.answer');
    Route::get('/teams/{team}/quizzes/{quiz}/battle/status', [QuizController::class, 'battleStatus'])->name('quizzes.battle.status');

    // Dashboard supporting endpoints
    Route::get('/dashboard/chart-data', [DashboardController::class, 'chartData'])->name('dashboard.chartData');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ✅ Realtime (Chat + Whiteboard)
    Route::post('/chat/send', [RealtimeController::class, 'sendMessage'])->name('chat.send');
    Route::post('/whiteboard/draw', [RealtimeController::class, 'draw'])->name('whiteboard.draw');

        // Team chat history
        Route::get('/chat/history/{team}', [RealtimeController::class, 'chatHistory'])->name('chat.history');
});

require __DIR__.'/auth.php';






