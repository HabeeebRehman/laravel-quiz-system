<?php

namespace App\Services;

use App\Models\Attempt;
use App\Models\Quiz;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Evaluates a submitted quiz attempt.
 *
 * The evaluator does NOT branch on question type. It iterates over the
 * quiz's questions, asks each question's type strategy to score and
 * normalize the user's submitted answer, and persists the results.
 *
 * Adding a new question type requires zero changes to this service.
 */
class QuizEvaluator
{
    /**
     * @param  Quiz  $quiz  Eager-loaded with questions.options expected.
     * @param  array<int, array{value: mixed}>  $submission  Keyed by question_id.
     * @param  string|null  $participantName
     */
    public function evaluate(Quiz $quiz, array $submission, ?string $participantName = null): Attempt
    {
        return DB::transaction(function () use ($quiz, $submission, $participantName) {
            $attempt = Attempt::create([
                'quiz_id' => $quiz->id,
                'participant_name' => $participantName,
                'score' => 0,
                'max_score' => $quiz->totalMarks(),
                'submitted_at' => Carbon::now(),
            ]);

            $totalAwarded = 0.0;

            foreach ($quiz->questions as $question) {
                $type = $question->questionType();
                $value = $submission[$question->id]['value'] ?? null;

                // Defensive: a missing answer scores 0 rather than blowing up.
                // Validation upstream should normally prevent this for required
                // questions, but evaluation must always be deterministic.
                $awarded = $value === null
                    ? 0.0
                    : $type->score($question, $value);

                $normalized = $value === null
                    ? null
                    : $type->normalizeForStorage($question, $value);

                $attempt->answers()->create([
                    'question_id' => $question->id,
                    'response' => $normalized,
                    'awarded_marks' => $awarded,
                ]);

                $totalAwarded += $awarded;
            }

            $attempt->update(['score' => $totalAwarded]);

            return $attempt->fresh('answers.question');
        });
    }
}
