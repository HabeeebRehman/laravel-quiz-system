<?php

namespace App\QuestionTypes;

use App\Models\Question;

class SingleChoiceType extends AbstractChoiceType
{
    public function key(): string
    {
        return 'single_choice';
    }

    public function label(): string
    {
        return 'Single Choice';
    }

    public function validationRules(Question $question): array
    {
        $optionIds = $question->options->pluck('id')->all();

        return [
            "answers.{$question->id}.value" => ['required', 'integer', 'in:'.implode(',', $optionIds)],
        ];
    }

    public function attemptView(): string
    {
        return 'questions.types.single_choice';
    }

    public function editorView(): string
    {
        return 'questions.editors.single_choice';
    }
}
