<?php

namespace App\Services\Evaluators;

use App\Contracts\EvaluatorInterface;
use App\Models\Question;

/**
 * Evaluates single-choice questions.
 * Correct if exactly the correct option is selected.
 */
class SingleChoiceEvaluator implements EvaluatorInterface
{
    public function evaluate(Question $question, mixed $value): bool
    {
        if (empty($value)) {
            return false;
        }

        $correctOption = $question->options()->where('is_correct', true)->first();

        if (!$correctOption) {
            return false;
        }

        return (int) $value === (int) $correctOption->id;
    }
}
