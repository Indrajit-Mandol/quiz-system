<?php

namespace App\Services\Evaluators;

use App\Contracts\EvaluatorInterface;
use App\Models\Question;

/**
 * Evaluates text-input questions.
 * The correct answer is stored as the text of the first option record with is_correct = true.
 * Comparison is case-insensitive and trims whitespace.
 */
class TextInputEvaluator implements EvaluatorInterface
{
    public function evaluate(Question $question, mixed $value): bool
    {
        if ($value === null || trim((string) $value) === '') {
            return false;
        }

        $correctOption = $question->options()->where('is_correct', true)->first();

        if (!$correctOption) {
            return false;
        }

        return strtolower(trim((string) $value)) === strtolower(trim((string) $correctOption->text));
    }
}
