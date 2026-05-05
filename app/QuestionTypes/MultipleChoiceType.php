<?php

namespace App\QuestionTypes;

use App\Models\Question;

class MultipleChoiceType extends AbstractChoiceType
{
    public function key(): string
    {
        return 'multiple_choice';
    }

    public function label(): string
    {
        return 'Multiple Choice';
    }

    public function validationRules(Question $question): array
    {
        $optionIds = $question->options->pluck('id')->all();

        return [
            "answers.{$question->id}.value" => ['required', 'array', 'min:1'],
            "answers.{$question->id}.value.*" => ['integer', 'in:'.implode(',', $optionIds)],
        ];
    }

    public function attemptView(): string
    {
        return 'questions.types.multiple_choice';
    }

    public function editorView(): string
    {
        return 'questions.editors.multiple_choice';
    }
}
