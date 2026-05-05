<?php

namespace App\Services;

use App\Models\Answer;

/**
 * Formats a stored Answer for display in result pages.
 *
 * This is intentionally NOT part of QuestionTypeContract: how an answer
 * is rendered in HTML/email/PDF/etc. is a presentation concern that
 * depends on the consumer, not on the question type. The shape of the
 * stored response is well-defined (see AnswersTable migration), so we
 * branch on shape, not on type key.
 */
class AnswerFormatter
{
    public static function format(Answer $answer): string
    {
        $response = $answer->response;
        if ($response === null) {
            return '(no answer)';
        }

        // Choice-style: array of option IDs. Look up the labels.
        if (is_array($response)) {
            $labels = $answer->question->options
                ->whereIn('id', $response)
                ->map(fn ($o) => $o->label ?? '(image)')
                ->all();
            return $labels ? implode(', ', $labels) : '(no answer)';
        }

        // Scalar: number or text input.
        return (string) $response;
    }
}
