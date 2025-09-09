<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizQuestion;
use App\Models\QuizSubmission;
use App\Models\Team;
use App\Models\SessionPoint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 use Illuminate\View\View;
 use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    // ✅ Show all quizzes for a team
    public function index(Team $team): View
    {
        $quizzes = Quiz::withCount('questions')
            ->where('team_id', $team->id)
            ->latest()
            ->get();

        return view('quizzes.index', compact('team', 'quizzes'));
    }

    // ✅ NEW: Show create form
    public function create(Team $team): View
    {
        return view('quizzes.create', compact('team'));
    }

    // ✅ Store new quiz
    public function store(Request $request, Team $team): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'questions' => ['array'],
            'questions.*.question' => ['required', 'string'],
            'questions.*.options' => ['required', 'array', 'min:2'],
            'questions.*.options.*' => ['required', 'string'],
            'questions.*.correct_index' => ['required', 'integer', 'min:0'],
        ]);

        $quiz = Quiz::create([
            'team_id' => $team->id,
            'title' => $validated['title']
        ]);

        if (!empty($validated['questions'])) {
            foreach ($validated['questions'] as $q) {
                \App\Models\QuizQuestion::create([
                    'quiz_id' => $quiz->id,
                    'question' => $q['question'],
                    'options' => $q['options'],
                    'correct_index' => $q['correct_index'],
                ]);
            }
        }

        return redirect()->route('quizzes.index', $team->id)
            ->with('status', '🎉 Quiz created successfully!');
    }

    // ✅ Show quiz with questions
    public function show(Team $team, Quiz $quiz): View
    {
        abort_unless($quiz->team_id === $team->id, 404);

        $questions = $quiz->questions()->get();

        return view('quizzes.show', compact('team', 'quiz', 'questions'));
    }

    // ✅ Add question to quiz
    public function addQuestion(Request $request, Team $team, Quiz $quiz): RedirectResponse
    {
        abort_unless($quiz->team_id === $team->id, 404);

        $validated = $request->validate([
            'question' => ['required', 'string'],
            'options' => ['required', 'array', 'min:2'],
            'options.*' => ['required', 'string'],
            'correct_index' => ['required', 'integer', 'min:0'],
        ]);

        QuizQuestion::create(['quiz_id' => $quiz->id] + $validated);

        return back()->with('status', '✅ Question added!');
    }

    // ✅ Submit answers
    public function submit(Request $request, Team $team, Quiz $quiz): RedirectResponse
    {
        abort_unless($quiz->team_id === $team->id, 404);

        $validated = $request->validate([
            'answers' => ['required', 'array'],
        ]);

        $submission = QuizSubmission::updateOrCreate(
            [
                'quiz_id' => $quiz->id,
                'user_id' => Auth::id(),
            ],
            ['score' => 0]
        );

        $score = 0;
        foreach ($quiz->questions as $question) {
            $selected = (int) ($validated['answers'][$question->id] ?? -1);
            $isCorrect = $selected === (int) $question->correct_index;

            QuizAnswer::updateOrCreate(
                [
                    'quiz_submission_id' => $submission->id,
                    'quiz_question_id' => $question->id,
                ],
                [
                    'selected_index' => $selected,
                    'is_correct' => $isCorrect,
                ]
            );

            if ($isCorrect) {
                $score++;
            }
        }

        $submission->update(['score' => $score]);

        // Award points
        SessionPoint::updateOrCreate(
            [
                'study_session_id' => optional($team->sessions()->latest()->first())->id,
                'user_id' => Auth::id(),
            ],
            [
                'points' => DB::raw('points + ' . max(1, $score)),
            ]
        );

        return back()->with('status', '🏆 Submitted! Score: ' . $score . ' / ' . $quiz->questions()->count());
    }
}




