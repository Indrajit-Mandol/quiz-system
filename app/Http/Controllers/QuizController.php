<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QuizController extends Controller
{
    // ── List ──────────────────────────────────────────────────────────────
    public function index()
    {
        $quizzes = Quiz::withCount('questions')->latest()->paginate(10);
        return view('quizzes.index', compact('quizzes'));
    }

    // ── Create / Store ────────────────────────────────────────────────────
    public function create()
    {
        $questionTypes = Question::TYPES;
        return view('quizzes.create', compact('questionTypes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $quiz = Quiz::create($data);

        return redirect()->route('quizzes.edit', $quiz)
            ->with('success', 'Quiz created. Now add your questions.');
    }

    // ── Show ──────────────────────────────────────────────────────────────
    public function show(Quiz $quiz)
    {
        $quiz->load('questions.options');
        return view('quizzes.show', compact('quiz'));
    }

    // ── Edit / Update ─────────────────────────────────────────────────────
    public function edit(Quiz $quiz)
    {
        $quiz->load('questions.options');
        $questionTypes = Question::TYPES;
        return view('quizzes.edit', compact('quiz', 'questionTypes'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $quiz->update($data);

        return redirect()->route('quizzes.edit', $quiz)
            ->with('success', 'Quiz updated successfully.');
    }

    // ── Destroy ───────────────────────────────────────────────────────────
    public function destroy(Quiz $quiz)
    {
        // Clean up any stored media files attached to questions
        foreach ($quiz->questions as $question) {
            if ($question->image_path) {
                Storage::disk('public')->delete($question->image_path);
            }
            foreach ($question->options as $option) {
                if ($option->image_path) {
                    Storage::disk('public')->delete($option->image_path);
                }
            }
        }

        $quiz->delete();

        return redirect()->route('quizzes.index')
            ->with('success', 'Quiz deleted.');
    }
}
