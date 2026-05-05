<?php

namespace Tests\Feature;

use App\Models\Quiz;
use App\Services\QuizEvaluator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizEvaluatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_evaluator_scores_a_mixed_quiz_end_to_end(): void
    {
        // Seed via the same DatabaseSeeder so the test exercises a realistic
        // dataset (binary + single + multi + number + text).
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $quiz = Quiz::with('questions.options')->firstOrFail();

        // Build a fully-correct submission keyed by question_id.
        $submission = [];
        foreach ($quiz->questions as $q) {
            if ($q->questionType()->hasOptions()) {
                $correctIds = $q->options->where('is_correct', true)->pluck('id');
                if ($q->type === 'multiple_choice') {
                    $submission[$q->id]['value'] = $correctIds->all();
                } else {
                    $submission[$q->id]['value'] = $correctIds->first();
                }
            } else {
                $submission[$q->id]['value'] = $q->correct_answer;
            }
        }

        $attempt = app(QuizEvaluator::class)->evaluate($quiz, $submission, 'Test Taker');

        $this->assertSame((float) $quiz->totalMarks(), $attempt->score);
        $this->assertSame((float) $quiz->totalMarks(), $attempt->max_score);
        $this->assertSame(100.0, $attempt->percentage());
        $this->assertCount($quiz->questions->count(), $attempt->answers);
    }

    public function test_evaluator_awards_zero_for_an_empty_submission(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $quiz = Quiz::with('questions.options')->firstOrFail();

        $attempt = app(QuizEvaluator::class)->evaluate($quiz, [], null);

        $this->assertSame(0.0, $attempt->score);
        $this->assertSame((float) $quiz->totalMarks(), $attempt->max_score);
    }
}
