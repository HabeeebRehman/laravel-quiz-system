<?php

namespace App\QuestionTypes;

use App\Models\Question;
use App\QuestionTypes\Contracts\QuestionTypeContract;

class TextInputType implements QuestionTypeContract
{
    public function key(): string
    {
        return 'text_input';
    }

    public function label(): string
    {
        return 'Text Input';
    }

    public function hasOptions(): bool
    {
        return false;
    }

    public function hasInlineAnswer(): bool
    {
        return true;
    }

    public function validationRules(Question $question): array
    {
        return [
            "answers.{$question->id}.value" => ['required', 'string', 'max:5000'],
        ];
    }

    public function submissionKey(Question $question): string
    {
        return "answers.{$question->id}.value";
    }

    public function normalizeForStorage(Question $question, mixed $submitted): mixed
    {
        return (string) $submitted;
    }

    public function score(Question $question, mixed $submitted): float
    {
        $expected = $question->correct_answer;
        if ($expected === null || $expected === '') {
            return 0.0;
        }

        // Case-insensitive trim comparison. Authors should mark text questions
        // for manual review if they need fuzzier matching; that would be a
        // separate question type rather than a flag on this one.
        $normalize = fn (string $v) => mb_strtolower(trim($v));

        return $normalize((string) $submitted) === $normalize((string) $expected)
            ? (float) $question->marks
            : 0.0;
    }

    public function attemptView(): string
    {
        return 'questions.types.text_input';
    }

    public function editorView(): string
    {
        return 'questions.editors.text_input';
    }
}
