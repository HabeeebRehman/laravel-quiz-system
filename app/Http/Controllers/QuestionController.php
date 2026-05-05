<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Quiz;
use App\QuestionTypes\QuestionTypeRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function __construct(protected QuestionTypeRegistry $registry) {}

    public function create(Quiz $quiz, Request $request): View
    {
        $type = $request->query('type', 'single_choice');
        if (! $this->registry->has($type)) {
            abort(404, "Unknown question type: {$type}");
        }

        return view('questions.create', [
            'quiz' => $quiz,
            'type' => $type,
            'typeOptions' => $this->registry->options(),
        ]);
    }

    public function store(Quiz $quiz, Request $request): RedirectResponse
    {
        $request->validate([
            'type' => ['required', 'string', Rule::in(array_keys($this->registry->all()))],
            'body' => ['required', 'string'],
            'video_url' => ['nullable', 'url'],
            'image' => ['nullable', 'image', 'max:4096'],
            'marks' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ]);

        $type = $this->registry->get($request->input('type'));

        $question = $quiz->questions()->create([
            'type' => $type->key(),
            'body' => $request->input('body'),
            'video_url' => $request->input('video_url'),
            'marks' => $request->input('marks', 1),
            'position' => ($quiz->questions()->max('position') ?? 0) + 1,
            'image_path' => $this->uploadImage($request, 'image'),
            'correct_answer' => $type->hasInlineAnswer() ? $request->input('correct_answer') : null,
        ]);

        if ($type->hasOptions()) {
            $this->syncOptions($question, $request);
        }

        return redirect()
            ->route('quizzes.show', $quiz)
            ->with('status', 'Question added.');
    }

    public function edit(Quiz $quiz, Question $question): View
    {
        abort_if($question->quiz_id !== $quiz->id, 404);
        $question->load('options');

        return view('questions.edit', [
            'quiz' => $quiz,
            'question' => $question,
            'typeOptions' => $this->registry->options(),
        ]);
    }

    public function update(Quiz $quiz, Question $question, Request $request): RedirectResponse
    {
        abort_if($question->quiz_id !== $quiz->id, 404);

        $request->validate([
            'body' => ['required', 'string'],
            'video_url' => ['nullable', 'url'],
            'image' => ['nullable', 'image', 'max:4096'],
            'marks' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ]);

        $type = $question->questionType();

        $payload = [
            'body' => $request->input('body'),
            'video_url' => $request->input('video_url'),
            'marks' => $request->input('marks', 1),
            'correct_answer' => $type->hasInlineAnswer() ? $request->input('correct_answer') : null,
        ];

        if ($newImage = $this->uploadImage($request, 'image')) {
            // Best-effort cleanup of the previous image; missing files are
            // non-fatal so we don't wrap the storage delete in a transaction.
            if ($question->image_path) {
                Storage::disk('public')->delete($question->image_path);
            }
            $payload['image_path'] = $newImage;
        }

        $question->update($payload);

        if ($type->hasOptions()) {
            $this->syncOptions($question, $request);
        }

        return redirect()
            ->route('quizzes.show', $quiz)
            ->with('status', 'Question updated.');
    }

    public function destroy(Quiz $quiz, Question $question): RedirectResponse
    {
        abort_if($question->quiz_id !== $quiz->id, 404);

        if ($question->image_path) {
            Storage::disk('public')->delete($question->image_path);
        }
        foreach ($question->options as $option) {
            if ($option->image_path) {
                Storage::disk('public')->delete($option->image_path);
            }
        }

        $question->delete();

        return redirect()
            ->route('quizzes.show', $quiz)
            ->with('status', 'Question deleted.');
    }

    /**
     * Replace this question's options with the submitted set.
     *
     * Options arrive as parallel arrays:
     *   options[i][label], options[i][image], options[i][is_correct]
     *
     * Doing a wholesale replace (rather than a diff) keeps the editor
     * simple — it's fine for an authoring tool with low option counts.
     */
    protected function syncOptions(Question $question, Request $request): void
    {
        $optionsInput = $request->input('options', []);
        $optionFiles = $request->file('options', []);

        // Drop existing options and their files.
        foreach ($question->options as $existing) {
            if ($existing->image_path) {
                Storage::disk('public')->delete($existing->image_path);
            }
        }
        $question->options()->delete();

        $position = 0;
        foreach ($optionsInput as $index => $opt) {
            $label = trim((string) ($opt['label'] ?? ''));
            $imageFile = $optionFiles[$index]['image'] ?? null;
            $imagePath = $imageFile ? $imageFile->store('options', 'public') : null;

            // Skip rows that are entirely blank — authors often leave a
            // trailing empty option row in the form.
            if ($label === '' && $imagePath === null) {
                continue;
            }

            $question->options()->create([
                'label' => $label === '' ? null : $label,
                'image_path' => $imagePath,
                'is_correct' => $this->isOptionMarkedCorrect($request, $index),
                'position' => $position++,
            ]);
        }
    }

    /**
     * Determine whether a given option index is marked correct.
     *
     * Single-choice and binary use a radio (`correct_option = i`).
     * Multiple-choice uses checkboxes (`options[i][is_correct] = 1`).
     * We accept either form so the same backend handles all three.
     */
    protected function isOptionMarkedCorrect(Request $request, int $index): bool
    {
        $radio = $request->input('correct_option');
        if ($radio !== null && (int) $radio === $index) {
            return true;
        }

        $opts = $request->input('options', []);
        return ! empty($opts[$index]['is_correct']);
    }

    protected function uploadImage(Request $request, string $field): ?string
    {
        if (! $request->hasFile($field)) {
            return null;
        }
        return $request->file($field)->store('questions', 'public');
    }
}
