<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Quiz;
use App\Services\QuizEvaluator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AttemptController extends Controller
{
    public function __construct(protected QuizEvaluator $evaluator) {}

    public function start(Quiz $quiz): View
    {
        $quiz->load('questions.options');

        if ($quiz->questions->isEmpty()) {
            abort(404, 'This quiz has no questions yet.');
        }

        return view('attempts.start', compact('quiz'));
    }

    public function submit(Quiz $quiz, Request $request): RedirectResponse
    {
        $quiz->load('questions.options');

        // Build the validation rules dynamically by asking each question
        // type for its rules. This is the only place rules are assembled —
        // controllers and views never branch on type.
        $rules = ['participant_name' => ['nullable', 'string', 'max:255']];
        foreach ($quiz->questions as $question) {
            $rules += $question->questionType()->validationRules($question);
        }

        try {
            $validated = $request->validate($rules);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        $attempt = $this->evaluator->evaluate(
            $quiz,
            $validated['answers'] ?? [],
            $validated['participant_name'] ?? null,
        );

        return redirect()->route('attempts.result', $attempt);
    }

    public function result(Attempt $attempt): View
    {
        $attempt->load(['quiz', 'answers.question.options']);
        return view('attempts.result', compact('attempt'));
    }
}
