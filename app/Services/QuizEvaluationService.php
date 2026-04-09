<?php

namespace App\Services;

use App\Models\Answer;
use App\Models\Attempt;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

/**
 * Orchestrates scoring of a complete quiz attempt.
 * Delegates per-question correctness to EvaluatorFactory.
 */
class QuizEvaluationService
{
    /**
     * Evaluate all answers in an attempt, persist correctness/marks, update attempt totals.
     *
     * @param  Attempt  $attempt
     * @param  array    $submittedAnswers  Keyed by question_id => raw value
     * @return Attempt  The updated attempt (with score and total_marks set).
     */
    public function evaluate(Attempt $attempt, array $submittedAnswers): Attempt
    {
        $quiz      = $attempt->quiz()->with('questions.options')->first();
        $questions = $quiz->questions;

        $totalScore = 0;
        $totalMarks = 0;

        DB::transaction(function () use ($attempt, $questions, $submittedAnswers, &$totalScore, &$totalMarks) {
            foreach ($questions as $question) {
                $rawValue  = $submittedAnswers[$question->id] ?? null;
                $evaluator = EvaluatorFactory::make($question->type);
                $isCorrect = $evaluator->evaluate($question, $rawValue);
                $awarded   = $isCorrect ? $question->marks : 0;

                // Normalise multiple_choice arrays to JSON for storage
                if ($question->type === 'multiple_choice' && is_array($rawValue)) {
                    $rawValue = json_encode($rawValue);
                }

                Answer::create([
                    'attempt_id'    => $attempt->id,
                    'question_id'   => $question->id,
                    'value'         => $rawValue,
                    'is_correct'    => $isCorrect,
                    'marks_awarded' => $awarded,
                ]);

                $totalScore += $awarded;
                $totalMarks += $question->marks;
            }

            $attempt->update([
                'score'        => $totalScore,
                'total_marks'  => $totalMarks,
                'submitted_at' => now(),
            ]);
        });

        return $attempt->fresh();
    }
}
