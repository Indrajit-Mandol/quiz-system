<?php

namespace App\Services\Evaluators;

use App\Contracts\EvaluatorInterface;
use App\Models\Question;

/**
 * Evaluates multiple-choice questions.
 * Correct only if the set of selected option ids exactly matches the set of correct option ids.
 */
class MultipleChoiceEvaluator implements EvaluatorInterface
{
    public function evaluate(Question $question, mixed $value): bool
    {
        // value is expected to be a JSON-encoded array of option ids or an array directly
        if (is_string($value)) {
            $selected = json_decode($value, true) ?? [];
        } else {
            $selected = (array) ($value ?? []);
        }

        if (empty($selected)) {
            return false;
        }

        $correctIds = $question->options()
            ->where('is_correct', true)
            ->pluck('id')
            ->map(fn($id) => (int) $id)
            ->sort()
            ->values()
            ->toArray();

        $selectedIds = array_map('intval', $selected);
        sort($selectedIds);

        return $selectedIds === $correctIds;
    }
}
