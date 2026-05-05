# Architecture

This document explains the design of the quiz system and — more importantly — why it's structured this way. Two goals drove every decision:

1. **All five required question types must work correctly today.**
2. **Adding a sixth, seventh, or tenth type tomorrow should be a small, local change.**

Most of the document is about goal 2.

## The core seam: `QuestionTypeContract`

Every question type in the system implements one interface:

```php
interface QuestionTypeContract
{
    public function key(): string;            // machine id, stored in questions.type
    public function label(): string;          // shown in the editor dropdown
    public function hasOptions(): bool;       // uses the options table?
    public function hasInlineAnswer(): bool;  // stores correct_answer on the question?
    public function validationRules(Question $q): array;
    public function submissionKey(Question $q): string;
    public function score(Question $q, mixed $submitted): float;
    public function normalizeForStorage(Question $q, mixed $submitted): mixed;
    public function attemptView(): string;    // Blade partial used during attempt
    public function editorView(): string;     // Blade partial used in the editor
}
```

This is the **only** place in the codebase where the difference between a binary question and a number-input question is encoded. Everything else dispatches through it.

### Why this contract specifically

The contract has to cover four operations the system performs on a question, and it has to cover them all the same way for every type:

| Operation | What the type tells the system |
|---|---|
| **Render in the editor** | Which Blade partial to include |
| **Render in the attempt** | Which Blade partial to include |
| **Validate the submitted answer** | Which Laravel validation rules to merge in |
| **Score the submitted answer** | Float between 0 and `$question->marks` |

If any of these were spread across the codebase as `switch ($type)` or `if ($type === 'binary')`, a new type would mean editing N files in N places. The contract collapses that to "one file per type".

### The central registry

`QuestionTypeRegistry` is a singleton bound by `QuestionTypeServiceProvider` that holds one instance of every registered type. Lookups happen by string key (`$registry->get('multiple_choice')`). The registry is the only thing the rest of the app consults — it never knows the concrete class names.

### How a new type is added

The provider's `$types` array is the only registration point:

```php
// app/Providers/QuestionTypeServiceProvider.php
protected array $types = [
    BinaryType::class,
    SingleChoiceType::class,
    MultipleChoiceType::class,
    NumberInputType::class,
    TextInputType::class,
    // RankingType::class,        ← add the new one here
];
```

Plus two Blade partials (editor + attempt views). That's the entire change. The editor dropdown picks it up automatically (because `QuizController::show` calls `$registry->options()`), validation picks it up (because `AttemptController::submit` builds rules by iterating `$quiz->questions`), and scoring picks it up (because `QuizEvaluator` calls `$question->questionType()->score(...)`).

## Data model

### Tables

| Table | Purpose |
|---|---|
| `quizzes` | Title + description |
| `questions` | Belongs to a quiz; has a `type` string column |
| `options` | Belongs to a question; used only by choice-style types |
| `attempts` | Belongs to a quiz; one row per submission |
| `answers` | Belongs to attempt + question; stores normalized response as JSON |

### Polymorphic answer storage

The trickiest data-modeling decision was: **how do we store answers for five very different question types in one table?**

Two options were considered:

1. **Per-type answer tables** (`binary_answers`, `text_answers`, …). Cleanly typed, but every new question type means a new table, which directly violates the extensibility goal.
2. **Single `answers` table with a JSON `response` column.** One shape per question type, branched on by shape (array vs scalar) at read time.

Option 2 won. The `response` column has a documented contract:

- Choice types → JSON array of option IDs (sorted, deduplicated): `[3, 5]`
- Number type → JSON-encoded float: `42.0`
- Text type → JSON-encoded string: `"Paris"`

Each question type's `normalizeForStorage()` enforces its own shape; readers (`AnswerFormatter`) inspect the shape, not the type key. A new question type that produces a new shape (e.g. an ordered list for ranking) just defines its own normalizer — no migration needed.

### Why `correct_answer` lives on `questions`, not in a sub-table

Number and text inputs need to store *one* expected value per question. Modeling that as an `options` row with `is_correct = true` would force the editor to render an option-builder UI for what's logically a single-field input. Instead, `questions.correct_answer` is a nullable text column, used only by types where `hasInlineAnswer()` returns true. This keeps the editor view trivial for those types.

### Why `type` is a string, not an enum or FK

Stored as a `varchar(64)` keyed to the registry. This means:

- Adding a type requires no `ALTER TABLE` and no enum migration.
- Removing a type from the registry doesn't break existing quiz data — orphaned questions surface as a clear `InvalidArgumentException` from the registry rather than silent data corruption.
- A `types` lookup table was avoided because the registry already serves that role at the application layer, where it can also carry behavior (validation rules, scoring) — not just metadata.

## Request flow

### Authoring

```
GET  /quizzes/{id}              → QuizController@show          (manage page)
GET  /quizzes/{id}/questions/create?type=X
                                → QuestionController@create    (uses registry → editor partial)
POST /quizzes/{id}/questions    → QuestionController@store     (validates + persists)
```

`QuestionController::syncOptions` does a wholesale replace of the option set on each save. For an authoring tool with low option counts this is simpler and more correct than a partial diff (no orphaned rows, no IDs to round-trip through hidden inputs).

### Taking & scoring

```
GET  /quizzes/{id}/attempt      → AttemptController@start
POST /quizzes/{id}/attempt      → AttemptController@submit  →  QuizEvaluator
GET  /attempts/{id}/result      → AttemptController@result
```

`AttemptController::submit` builds its validation rules by walking `$quiz->questions` and asking each question's type for its rules. Then `QuizEvaluator::evaluate` walks the same list, asks each type to score and normalize the submitted answer, and writes one `answers` row per question inside a transaction. **Neither method ever names a specific type.**

## Extensibility checklist (worked example)

Suppose we want a "Ranking" question type — user must drag options into the correct order.

1. New file: `app/QuestionTypes/RankingType.php` — implements the contract. `score()` returns full marks if the submitted ordered array matches the option `position` ordering.
2. New view: `resources/views/questions/editors/ranking.blade.php` — reuses `_options_builder` with a `correctMode` of `'order'` (or its own UI).
3. New view: `resources/views/questions/types/ranking.blade.php` — renders draggable list items.
4. One-line edit: append `RankingType::class` to `QuestionTypeServiceProvider::$types`.

Things that **don't** need to change:

- `QuizEvaluator` — already type-agnostic
- `QuestionController` — already type-agnostic (uses `$type->hasOptions()` / `hasInlineAnswer()`)
- `AttemptController` — already type-agnostic
- Migrations — `response` is JSON; ordered arrays fit
- All existing views — `_common_fields` and the type dispatchers handle this automatically

## Things explicitly kept out of the contract

A few responsibilities live as separate services rather than methods on the contract, because they're consumer-specific concerns:

- **`AnswerFormatter`** — renders an `Answer` as a human-readable string. The HTML result page wants something different from what (say) a CSV export would want, so formatting is deliberately not a contract method.
- **Marks display** — also presentation-only; the model owns the number, the view owns how it's shown.

The general rule: the contract holds operations the *domain* must perform on a question. Anything that's "how do we present this for a particular consumer" stays in service classes that consumers can swap in.

## Trade-offs and acknowledged limits

- **No partial credit on multi-choice.** The default scoring rule is exact-set match. A type that wants partial credit can simply implement its own `score()` returning a fraction of `$question->marks` — the contract permits any float in `[0, marks]`, and `QuizEvaluator` already sums whatever each type returns.
- **Text matching is exact (case-insensitive trim).** Fuzzy matching would belong in a separate `FuzzyTextInputType` rather than a flag on the existing one — keeps each type's behavior unambiguous.
- **No authentication.** The brief explicitly excludes it. The `attempts` table records a `participant_name` string for tracking, but there's no concept of a logged-in user or per-user attempt history. Adding auth would mean a `user_id` FK on `attempts` and middleware on the routes — no architectural changes.
- **Image storage is local-disk only.** Switching to S3 is one change in `config/filesystems.php` plus an environment variable; nothing in the controllers or models hardcodes the disk name.
- **Bulk question reordering isn't exposed in the UI.** The data model supports `position` ordering and the manage page renders questions in position order; a drag-to-reorder UI would be a frontend-only addition.
