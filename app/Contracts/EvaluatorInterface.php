<?php

namespace App\Contracts;

use App\Models\Question;

/**
 * Every question type must implement this contract.
 * To add a new question type, create a new Evaluator class,
 * implement this interface, and register it in EvaluatorFactory.
 * No other part of the system needs to change.
 */
interface EvaluatorInterface
{
    /**
     * Evaluate the submitted answer against the question's correct answer(s).
     *
     * @param  Question  $question  The question being evaluated.
     * @param  mixed     $value     The raw submitted answer value.
     * @return bool  True if the answer is fully correct.
     */
    public function evaluate(Question $question, mixed $value): bool;
}
