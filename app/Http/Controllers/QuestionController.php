<?php

namespace App\Http\Controllers;

use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QuestionController extends Controller
{
    // ── Store ──────────────────────────────────────────────────────────────
    public function store(Request $request, Quiz $quiz)
    {
        $data = $request->validate([
            'type'      => 'required|in:' . implode(',', array_keys(Question::TYPES)),
            'body'      => 'required|string',
            'image'     => 'nullable|image|max:2048',
            'video_url' => 'nullable|url',
            'marks'     => 'required|integer|min:1',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('uploads/questions', 'public');
        }

        $question = $quiz->questions()->create([
            'type'       => $data['type'],
            'body'       => $data['body'],
            'image_path' => $imagePath,
            'video_url'  => $data['video_url'] ?? null,
            'marks'      => $data['marks'],
            'order'      => $quiz->questions()->max('order') + 1,
        ]);

        // Persist options if provided
        $this->syncOptions($request, $question);

        return redirect()->route('quizzes.edit', $quiz)
            ->with('success', 'Question added.');
    }

    // ── Update ─────────────────────────────────────────────────────────────
    public function update(Request $request, Quiz $quiz, Question $question)
    {
        $data = $request->validate([
            'type'      => 'required|in:' . implode(',', array_keys(Question::TYPES)),
            'body'      => 'required|string',
            'image'     => 'nullable|image|max:2048',
            'video_url' => 'nullable|url',
            'marks'     => 'required|integer|min:1',
        ]);

        if ($request->hasFile('image')) {
            if ($question->image_path) {
                Storage::disk('public')->delete($question->image_path);
            }
            $data['image_path'] = $request->file('image')->store('uploads/questions', 'public');
        }

        $question->update([
            'type'       => $data['type'],
            'body'       => $data['body'],
            'image_path' => $data['image_path'] ?? $question->image_path,
            'video_url'  => $data['video_url'] ?? null,
            'marks'      => $data['marks'],
        ]);

        $this->syncOptions($request, $question);

        return redirect()->route('quizzes.edit', $quiz)
            ->with('success', 'Question updated.');
    }

    // ── Destroy ────────────────────────────────────────────────────────────
    public function destroy(Quiz $quiz, Question $question)
    {
        if ($question->image_path) {
            Storage::disk('public')->delete($question->image_path);
        }
        foreach ($question->options as $option) {
            if ($option->image_path) {
                Storage::disk('public')->delete($option->image_path);
            }
        }

        $question->delete();

        return redirect()->route('quizzes.edit', $quiz)
            ->with('success', 'Question deleted.');
    }

    // ── Private helpers ────────────────────────────────────────────────────

    /**
     * Sync options submitted with the question form.
     *
     * Expects arrays: options[n][text], options[n][is_correct], options[n][image]
     * For number_input / text_input: a single "correct_answer" field is also accepted
     * which is stored as one option record with is_correct = true.
     */
    private function syncOptions(Request $request, Question $question): void
    {
        // Delete existing options (images first)
        foreach ($question->options as $opt) {
            if ($opt->image_path) {
                Storage::disk('public')->delete($opt->image_path);
            }
        }
        $question->options()->delete();

        // Input-type questions store the answer as a single option row
        if (in_array($question->type, ['number_input', 'text_input'])) {
            $answer = $request->input('correct_answer');
            if ($answer !== null && $answer !== '') {
                Option::create([
                    'question_id' => $question->id,
                    'text'        => $answer,
                    'is_correct'  => true,
                    'order'       => 0,
                ]);
            }
            return;
        }

        // Option-based types
        $optionsData = $request->input('options', []);
        $optionFiles = $request->file('options', []);

        foreach ($optionsData as $i => $opt) {
            $text      = $opt['text'] ?? null;
            $correct   = isset($opt['is_correct']) && $opt['is_correct'] == '1';
            $imagePath = null;

            if (isset($optionFiles[$i]['image']) && $optionFiles[$i]['image']->isValid()) {
                $imagePath = $optionFiles[$i]['image']->store('uploads/options', 'public');
            }

            if ($text || $imagePath) {
                Option::create([
                    'question_id' => $question->id,
                    'text'        => $text,
                    'image_path'  => $imagePath,
                    'is_correct'  => $correct,
                    'order'       => $i,
                ]);
            }
        }
    }
}
