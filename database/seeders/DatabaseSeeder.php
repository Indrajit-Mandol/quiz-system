<?php

namespace Database\Seeders;

use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed a sample quiz with one question of each type.
     */
    public function run(): void
    {
        $quiz = Quiz::create([
            'title'       => 'Sample Quiz — All Question Types',
            'description' => 'A demonstration quiz covering all 5 supported question types.',
        ]);

        // 1. Binary
        $q1 = $quiz->questions()->create([
            'type'  => 'binary',
            'body'  => 'Is the Earth round?',
            'marks' => 1,
            'order' => 1,
        ]);
        $q1->options()->createMany([
            ['text' => 'Yes', 'is_correct' => true,  'order' => 0],
            ['text' => 'No',  'is_correct' => false, 'order' => 1],
        ]);

        // 2. Single choice
        $q2 = $quiz->questions()->create([
            'type'  => 'single_choice',
            'body'  => 'Which planet is closest to the Sun?',
            'marks' => 2,
            'order' => 2,
        ]);
        $q2->options()->createMany([
            ['text' => 'Venus',   'is_correct' => false, 'order' => 0],
            ['text' => 'Mercury', 'is_correct' => true,  'order' => 1],
            ['text' => 'Earth',   'is_correct' => false, 'order' => 2],
            ['text' => 'Mars',    'is_correct' => false, 'order' => 3],
        ]);

        // 3. Multiple choice
        $q3 = $quiz->questions()->create([
            'type'  => 'multiple_choice',
            'body'  => 'Which of the following are programming languages?',
            'marks' => 2,
            'order' => 3,
        ]);
        $q3->options()->createMany([
            ['text' => 'PHP',    'is_correct' => true,  'order' => 0],
            ['text' => 'HTML',   'is_correct' => false, 'order' => 1],
            ['text' => 'Python', 'is_correct' => true,  'order' => 2],
            ['text' => 'CSS',    'is_correct' => false, 'order' => 3],
        ]);

        // 4. Number input
        $q4 = $quiz->questions()->create([
            'type'  => 'number_input',
            'body'  => 'How many days are in a leap year?',
            'marks' => 1,
            'order' => 4,
        ]);
        $q4->options()->create(['text' => '366', 'is_correct' => true, 'order' => 0]);

        // 5. Text input
        $q5 = $quiz->questions()->create([
            'type'  => 'text_input',
            'body'  => 'What is the capital of France?',
            'marks' => 1,
            'order' => 5,
        ]);
        $q5->options()->create(['text' => 'Paris', 'is_correct' => true, 'order' => 0]);
    }
}
