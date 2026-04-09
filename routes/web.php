<?php

use App\Http\Controllers\AttemptController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

// Home → quiz list
Route::get('/', fn() => redirect()->route('quizzes.index'));

// Quiz CRUD
Route::resource('quizzes', QuizController::class);

// Questions (nested under quiz)
Route::prefix('quizzes/{quiz}/questions')->name('quizzes.questions.')->group(function () {
    Route::post('/',                  [QuestionController::class, 'store'])->name('store');
    Route::put('/{question}',         [QuestionController::class, 'update'])->name('update');
    Route::delete('/{question}',      [QuestionController::class, 'destroy'])->name('destroy');
});

// Attempts
Route::get('/quizzes/{quiz}/attempt',  [AttemptController::class, 'create'])->name('quizzes.attempt');
Route::post('/quizzes/{quiz}/attempt', [AttemptController::class, 'store'])->name('attempts.store');
Route::get('/attempts/{attempt}/result', [AttemptController::class, 'result'])->name('attempts.result');
