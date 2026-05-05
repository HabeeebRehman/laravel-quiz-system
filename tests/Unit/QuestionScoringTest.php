<?php

namespace Tests\Unit;

use App\Models\Option;
use App\Models\Question;
use App\QuestionTypes\BinaryType;
use App\QuestionTypes\MultipleChoiceType;
use App\QuestionTypes\NumberInputType;
use App\QuestionTypes\SingleChoiceType;
use App\QuestionTypes\TextInputType;
use Illuminate\Database\Eloquent\Collection;
use Tests\TestCase;

/**
 * Verifies the scoring contract for every supported question type.
 *
 * These tests don't touch the database — they construct lightweight in-memory
 * Question/Option models and call the type strategies directly. This keeps
 * scoring logic trivially testable as a unit.
 */
class QuestionScoringTest extends TestCase
{
    /**
     * Build an in-memory Question with attached Options collection.
     *
     * @param  array<int, array{id: int, is_correct: bool}>  $optionData
     */
    private function questionWithOptions(int $marks, array $optionData): Question
    {
        $question = new Question(['marks' => $marks]);
        $question->id = 1;
        $question->setRelation('options', new Collection(array_map(function ($o) {
            $opt = new Option(['is_correct' => $o['is_correct']]);
            $opt->id = $o['id'];
            return $opt;
        }, $optionData)));
        return $question;
    }

    public function test_binary_awards_full_marks_for_correct_choice(): void
    {
        $q = $this->questionWithOptions(1, [
            ['id' => 10, 'is_correct' => true],
            ['id' => 11, 'is_correct' => false],
        ]);

        $this->assertSame(1.0, (new BinaryType())->score($q, 10));
        $this->assertSame(0.0, (new BinaryType())->score($q, 11));
    }

    public function test_single_choice_only_correct_when_chosen_id_matches(): void
    {
        $q = $this->questionWithOptions(5, [
            ['id' => 1, 'is_correct' => false],
            ['id' => 2, 'is_correct' => true],
            ['id' => 3, 'is_correct' => false],
        ]);

        $this->assertSame(5.0, (new SingleChoiceType())->score($q, 2));
        $this->assertSame(0.0, (new SingleChoiceType())->score($q, 1));
    }

    public function test_multiple_choice_requires_exact_set_match(): void
    {
        $q = $this->questionWithOptions(3, [
            ['id' => 1, 'is_correct' => true],
            ['id' => 2, 'is_correct' => false],
            ['id' => 3, 'is_correct' => true],
            ['id' => 4, 'is_correct' => false],
        ]);

        $type = new MultipleChoiceType();

        // exact match in any order
        $this->assertSame(3.0, $type->score($q, [1, 3]));
        $this->assertSame(3.0, $type->score($q, [3, 1]));

        // partial credit is NOT given by the default scoring rule
        $this->assertSame(0.0, $type->score($q, [1]));
        // extra wrong selections invalidate
        $this->assertSame(0.0, $type->score($q, [1, 3, 2]));
        // entirely wrong
        $this->assertSame(0.0, $type->score($q, [2, 4]));
    }

    public function test_number_input_uses_numeric_equality(): void
    {
        $q = new Question(['marks' => 2, 'correct_answer' => '391']);
        $q->id = 99;

        $type = new NumberInputType();

        $this->assertSame(2.0, $type->score($q, 391));
        $this->assertSame(2.0, $type->score($q, '391'));     // string accepted
        $this->assertSame(2.0, $type->score($q, 391.0));     // float accepted
        $this->assertSame(0.0, $type->score($q, 392));
    }

    public function test_text_input_is_case_insensitive_and_trimmed(): void
    {
        $q = new Question(['marks' => 1, 'correct_answer' => 'Paris']);
        $q->id = 100;

        $type = new TextInputType();

        $this->assertSame(1.0, $type->score($q, 'Paris'));
        $this->assertSame(1.0, $type->score($q, 'paris'));
        $this->assertSame(1.0, $type->score($q, '  PARIS  '));
        $this->assertSame(0.0, $type->score($q, 'London'));
    }

    public function test_choice_normalize_for_storage_returns_sorted_int_array(): void
    {
        $q = $this->questionWithOptions(1, [
            ['id' => 1, 'is_correct' => true],
            ['id' => 2, 'is_correct' => true],
        ]);
        $type = new MultipleChoiceType();

        $this->assertSame([1, 2], $type->normalizeForStorage($q, ['2', '1']));
        $this->assertSame([5], $type->normalizeForStorage($q, '5'));
    }
}
