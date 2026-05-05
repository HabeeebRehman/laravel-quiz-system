<?php

namespace App\QuestionTypes;

use App\Models\Question;
use App\QuestionTypes\Contracts\QuestionTypeContract;

/**
 * Base class for choice-driven question types (binary, single, multiple).
 *
 * Centralizes option-handling logic so concrete types only specify the
 * differences (cardinality of selection, validation rules).
 */
abstract class AbstractChoiceType implements QuestionTypeContract
{
    public function hasOptions(): bool
    {
        return true;
    }

    public function hasInlineAnswer(): bool
    {
        return false;
    }

    public function submissionKey(Question $question): string
    {
        return "answers.{$question->id}.value";
    }

    public function normalizeForStorage(Question $question, mixed $submitted): mixed
    {
        // Always store as a sorted array of integer option IDs so that
        // single-choice and multi-choice are comparable in the same shape.
        $ids = is_array($submitted) ? $submitted : [$submitted];
        $ids = array_values(array_filter(array_map('intval', $ids)));
        sort($ids);
        return $ids;
    }

    public function score(Question $question, mixed $submitted): float
    {
        $submittedIds = $this->normalizeForStorage($question, $submitted);

        $correctIds = $question->options
            ->where('is_correct', true)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->sort()
            ->values()
            ->all();

        // Exact-set match: order-independent equality of the two id arrays.
        return $submittedIds === $correctIds ? (float) $question->marks : 0.0;
    }
}
