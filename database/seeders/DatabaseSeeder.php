<?php

namespace Database\Seeders;

use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $quiz = Quiz::create([
            'title' => 'General Knowledge Sampler',
            'description' => 'A demo quiz covering all five supported question types.',
        ]);

        // 1. Binary
        $q = Question::create([
            'quiz_id' => $quiz->id,
            'type' => 'binary',
            'body' => '<p>The Earth orbits the Sun.</p>',
            'marks' => 1,
            'position' => 1,
        ]);
        Option::insert([
            ['question_id' => $q->id, 'label' => 'True', 'is_correct' => true, 'position' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q->id, 'label' => 'False', 'is_correct' => false, 'position' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 2. Single choice
        $q = Question::create([
            'quiz_id' => $quiz->id,
            'type' => 'single_choice',
            'body' => '<p>Which planet is known as the <strong>Red Planet</strong>?</p>',
            'marks' => 2,
            'position' => 2,
        ]);
        Option::insert([
            ['question_id' => $q->id, 'label' => 'Venus', 'is_correct' => false, 'position' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q->id, 'label' => 'Mars', 'is_correct' => true, 'position' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q->id, 'label' => 'Jupiter', 'is_correct' => false, 'position' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q->id, 'label' => 'Saturn', 'is_correct' => false, 'position' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 3. Multiple choice
        $q = Question::create([
            'quiz_id' => $quiz->id,
            'type' => 'multiple_choice',
            'body' => '<p>Which of these are <em>prime</em> numbers? (Select all that apply.)</p>',
            'marks' => 3,
            'position' => 3,
        ]);
        Option::insert([
            ['question_id' => $q->id, 'label' => '2', 'is_correct' => true, 'position' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q->id, 'label' => '4', 'is_correct' => false, 'position' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q->id, 'label' => '7', 'is_correct' => true, 'position' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q->id, 'label' => '9', 'is_correct' => false, 'position' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q->id, 'label' => '11', 'is_correct' => true, 'position' => 4, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 4. Number input
        Question::create([
            'quiz_id' => $quiz->id,
            'type' => 'number_input',
            'body' => '<p>What is <strong>17 × 23</strong>?</p>',
            'marks' => 2,
            'position' => 4,
            'correct_answer' => '391',
        ]);

        // 5. Text input
        Question::create([
            'quiz_id' => $quiz->id,
            'type' => 'text_input',
            'body' => '<p>What is the capital of France?</p>',
            'marks' => 1,
            'position' => 5,
            'correct_answer' => 'Paris',
            'video_url' => 'https://www.youtube.com/watch?v=AQ6GdjE-tn0',
        ]);

        $this->command->info("Seeded quiz #{$quiz->id} with {$quiz->questions()->count()} questions.");
    }
}
