<?php

namespace App\Services\Evaluators;

use App\Contracts\EvaluatorInterface;
use App\Models\Question;

/**
 * Evaluates binary (Yes/No, True/False) questions.
 * Correct if the submitted option id matches the correct option.
 */
class BinaryEvaluator implements EvaluatorInterface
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
