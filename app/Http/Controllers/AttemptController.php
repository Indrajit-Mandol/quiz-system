<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Quiz;
use App\Services\QuizEvaluationService;
use Illuminate\Http\Request;

class AttemptController extends Controller
{
    public function __construct(private QuizEvaluationService $evaluationService) {}

    // ── Show the attempt form ─────────────────────────────────────────────
    public function create(Quiz $quiz)
    {
        $quiz->load('questions.options');

        if ($quiz->questions->isEmpty()) {
            return redirect()->route('quizzes.show', $quiz)
                ->with('error', 'This quiz has no questions yet.');
        }

        return view('attempts.create', compact('quiz'));
    }

    // ── Submit answers ────────────────────────────────────────────────────
    public function store(Request $request, Quiz $quiz)
    {
        $request->validate([
            'participant_name' => 'nullable|string|max:255',
        ]);

        $attempt = Attempt::create([
            'quiz_id'          => $quiz->id,
            'participant_name' => $request->input('participant_name', 'Anonymous'),
        ]);

        // Build keyed array: question_id => submitted value
        $submittedAnswers = [];
        foreach ($quiz->questions as $question) {
            $key = 'question_' . $question->id;

            if ($question->type === 'multiple_choice') {
                $submittedAnswers[$question->id] = $request->input($key, []);
            } else {
                $submittedAnswers[$question->id] = $request->input($key);
            }
        }

        $attempt = $this->evaluationService->evaluate($attempt, $submittedAnswers);

        return redirect()->route('attempts.result', $attempt)
            ->with('success', 'Quiz submitted successfully!');
    }

    // ── Show result ───────────────────────────────────────────────────────
    public function result(Attempt $attempt)
    {
        $attempt->load(['quiz', 'answers.question.options']);
        return view('attempts.result', compact('attempt'));
    }
}
