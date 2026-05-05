<?php

namespace App\QuestionTypes;

use App\Models\Question;
use App\QuestionTypes\Contracts\QuestionTypeContract;

class NumberInputType implements QuestionTypeContract
{
    public function key(): string
    {
        return 'number_input';
    }

    public function label(): string
    {
        return 'Number Input';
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
            "answers.{$question->id}.value" => ['required', 'numeric'],
        ];
    }

    public function submissionKey(Question $question): string
    {
        return "answers.{$question->id}.value";
    }

    public function normalizeForStorage(Question $question, mixed $submitted): mixed
    {
        // Store as float so 1 == 1.0 comparisons later are clean.
        return (float) $submitted;
    }

    public function score(Question $question, mixed $submitted): float
    {
        $expected = $question->correct_answer;
        if ($expected === null) {
            return 0.0;
        }

        // Tolerance allows correct_answer to be stored as "42" or "42.0"
        // and matched against either form on submission.
        $tolerance = 1e-9;
        return abs(((float) $submitted) - ((float) $expected)) < $tolerance
            ? (float) $question->marks
            : 0.0;
    }

    public function attemptView(): string
    {
        return 'questions.types.number_input';
    }

    public function editorView(): string
    {
        return 'questions.editors.number_input';
    }
}
