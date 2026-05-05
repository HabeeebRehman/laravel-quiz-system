<?php

namespace App\QuestionTypes;

use App\Models\Question;

class BinaryType extends AbstractChoiceType
{
    public function key(): string
    {
        return 'binary';
    }

    public function label(): string
    {
        return 'Binary (Yes/No or True/False)';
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
        return 'questions.types.binary';
    }

    public function editorView(): string
    {
        return 'questions.editors.binary';
    }
}
