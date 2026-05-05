<?php

namespace App\QuestionTypes\Contracts;

use App\Models\Question;

/**
 * Contract that every question type must implement.
 *
 * This is the core extensibility point of the system. To add a new question
 * type, create a class implementing this interface and register it in the
 * QuestionTypeRegistry. No other code in the application should require
 * modification.
 */
interface QuestionTypeContract
{
    /**
     * Unique machine-readable identifier (e.g. "binary", "single_choice").
     * Stored in the questions.type column.
     */
    public function key(): string;

    /**
     * Human-readable label shown in the question editor UI.
     */
    public function label(): string;

    /**
     * Whether this type uses the `options` table.
     * - Choice-style types (binary, single, multiple) return true.
     * - Free-input types (number, text) return false.
     */
    public function hasOptions(): bool;

    /**
     * Whether the correct answer is stored on the Question itself (in correct_answer column)
     * rather than as flagged option(s). True for number/text input types.
     */
    public function hasInlineAnswer(): bool;

    /**
     * Validation rules applied to the user's submitted answer for ONE question.
     * Receives the Question so rules can adapt (e.g. multi-choice option IDs).
     *
     * The submitted value lives under the array key returned by submissionKey().
     *
     * @return array<string, mixed>
     */
    public function validationRules(Question $question): array;

    /**
     * The form field name used in the attempt form for a question's answer.
     * Defaults follow the pattern answers.{question_id}.value but a type may
     * override (e.g. multi-choice uses an array).
     */
    public function submissionKey(Question $question): string;

    /**
     * Score the user's submitted answer.
     *
     * Returns a float between 0.0 and the question's marks. Most types
     * return either 0 or full marks but the contract allows partial credit
     * (e.g. a future "fill-in-the-blanks" type with per-blank scoring).
     *
     * @param  mixed  $submitted  The raw value submitted by the user (already validated).
     */
    public function score(Question $question, mixed $submitted): float;

    /**
     * Normalize the submitted answer into a canonical form for storage in
     * the answers table. The result is JSON-encoded by the caller.
     *
     * For choice types: array of option IDs.
     * For input types: scalar string/number.
     */
    public function normalizeForStorage(Question $question, mixed $submitted): mixed;

    /**
     * Blade partial used to render the question in the attempt form.
     * e.g. "questions.types.single_choice".
     */
    public function attemptView(): string;

    /**
     * Blade partial used to render this question type in the editor.
     */
    public function editorView(): string;
}
