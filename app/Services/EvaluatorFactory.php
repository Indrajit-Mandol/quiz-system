<?php

namespace App\Services;

use App\Contracts\EvaluatorInterface;
use App\Services\Evaluators\BinaryEvaluator;
use App\Services\Evaluators\MultipleChoiceEvaluator;
use App\Services\Evaluators\NumberInputEvaluator;
use App\Services\Evaluators\SingleChoiceEvaluator;
use App\Services\Evaluators\TextInputEvaluator;
use InvalidArgumentException;

/**
 * Central registry that maps question types to their Evaluator implementations.
 *
 * To add a new question type:
 *  1. Create a new Evaluator class implementing EvaluatorInterface.
 *  2. Add one line to the $evaluators map below.
 *  3. Add the type to Question::TYPES.
 *  That is all — no other file needs to change.
 */
class EvaluatorFactory
{
    private static array $evaluators = [
        'binary'          => BinaryEvaluator::class,
        'single_choice'   => SingleChoiceEvaluator::class,
        'multiple_choice' => MultipleChoiceEvaluator::class,
        'number_input'    => NumberInputEvaluator::class,
        'text_input'      => TextInputEvaluator::class,
    ];

    public static function make(string $type): EvaluatorInterface
    {
        if (!isset(self::$evaluators[$type])) {
            throw new InvalidArgumentException("No evaluator registered for question type: [{$type}]");
        }

        return app(self::$evaluators[$type]);
    }

    /**
     * Allow runtime registration of new evaluators (useful for packages / plugins).
     */
    public static function register(string $type, string $evaluatorClass): void
    {
        self::$evaluators[$type] = $evaluatorClass;
    }
}
