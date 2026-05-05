<?php

use App\Http\Controllers\AttemptController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('quizzes.index'));

// Quiz CRUD
Route::resource('quizzes', QuizController::class);

// Question CRUD nested under a quiz
Route::prefix('quizzes/{quiz}')->group(function () {
    Route::get('questions/create', [QuestionController::class, 'create'])->name('questions.create');
    Route::post('questions', [QuestionController::class, 'store'])->name('questions.store');
    Route::get('questions/{question}/edit', [QuestionController::class, 'edit'])->name('questions.edit');
    Route::put('questions/{question}', [QuestionController::class, 'update'])->name('questions.update');
    Route::delete('questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');
});

// Attempt flow
Route::get('quizzes/{quiz}/attempt', [AttemptController::class, 'start'])->name('attempts.start');
Route::post('quizzes/{quiz}/attempt', [AttemptController::class, 'submit'])->name('attempts.submit');
Route::get('attempts/{attempt}/result', [AttemptController::class, 'result'])->name('attempts.result');
