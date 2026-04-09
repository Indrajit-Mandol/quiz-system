<?php

namespace App\Services\Evaluators;

use App\Contracts\EvaluatorInterface;
use App\Models\Question;

/**
 * Evaluates number-input questions.
 * The correct answer is stored as the text of the first option record with is_correct = true.
 * Comparison is numeric to handle "42" == "42.0".
 */
class NumberInputEvaluator implements EvaluatorInterface
{
    public function evaluate(Question $question, mixed $value): bool
    {
        if ($value === null || $value === '') {
            return false;
        }

        $correctOption = $question->options()->where('is_correct', true)->first();

        if (!$correctOption) {
            return false;
        }

        if (!is_numeric($value) || !is_numeric($correctOption->text)) {
            return false;
        }

        return (float) $value === (float) $correctOption->text;
    }
}
