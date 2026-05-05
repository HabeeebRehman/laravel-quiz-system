<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\QuestionTypes\QuestionTypeRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function __construct(protected QuestionTypeRegistry $registry) {}

    public function index(): View
    {
        $quizzes = Quiz::withCount('questions')->latest()->get();
        return view('quizzes.index', compact('quizzes'));
    }

    public function create(): View
    {
        return view('quizzes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        $quiz = Quiz::create($data);

        return redirect()
            ->route('quizzes.show', $quiz)
            ->with('status', 'Quiz created. Add some questions to get started.');
    }

    public function show(Quiz $quiz): View
    {
        $quiz->load('questions.options');
        return view('quizzes.show', [
            'quiz' => $quiz,
            'typeOptions' => $this->registry->options(),
        ]);
    }

    public function edit(Quiz $quiz): View
    {
        return view('quizzes.edit', compact('quiz'));
    }

    public function update(Request $request, Quiz $quiz): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        $quiz->update($data);

        return redirect()
            ->route('quizzes.show', $quiz)
            ->with('status', 'Quiz updated.');
    }

    public function destroy(Quiz $quiz): RedirectResponse
    {
        $quiz->delete();
        return redirect()
            ->route('quizzes.index')
            ->with('status', 'Quiz deleted.');
    }
}
