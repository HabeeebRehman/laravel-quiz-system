# Dynamic Quiz System

A Laravel-based quiz platform that supports multiple question types (binary, single choice, multiple choice, number input, text input) with rich-text questions, image uploads, and embedded video.

The system is designed for **extensibility**: a new question type is added by writing one strategy class and a couple of Blade partials — no controller, model, validator, scorer, or migration needs to change.

## Requirements

- PHP 8.2+ with the standard Laravel extensions (`mbstring`, `pdo`, `xml`, `bcmath`, `fileinfo`, `gd` or `imagick`)
- Composer 2.x
- SQLite (default) **or** MySQL 8.x
- Node is **not** required — the UI is server-rendered Blade with inline CSS.

## Setup

```bash
# 1. Install PHP dependencies
composer install

# 2. Environment + app key
cp .env.example .env
php artisan key:generate

# 3. Database (SQLite default; the file is created automatically)
touch database/database.sqlite
php artisan migrate --seed

# 4. Storage symlink so uploaded images render
php artisan storage:link

# 5. Serve
php artisan serve
```

Open <http://localhost:8000>. The seeded "General Knowledge Sampler" quiz exercises every supported question type.

### Using MySQL instead

Edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quiz_system
DB_USERNAME=root
DB_PASSWORD=
```

Then `php artisan migrate --seed`.

## Running the tests

```bash
php artisan test
```

The suite covers:

- `tests/Unit/QuestionScoringTest.php` — every question type's scoring rule
- `tests/Feature/QuizEvaluatorTest.php` — end-to-end evaluation against the seeded quiz

## Application flow

1. **Manage** at `/quizzes` → create a quiz → add questions one at a time, picking a type from the dropdown.
2. **Attempt** at `/quizzes/{id}/attempt` → answer every question → submit.
3. **Result** at `/attempts/{id}/result` → score breakdown with the correct answer revealed for each question.

## Project layout

```
app/
  Http/Controllers/      QuizController, QuestionController, AttemptController
  Models/                Quiz, Question, Option, Attempt, Answer
  QuestionTypes/         Strategy classes + the central registry
    Contracts/             QuestionTypeContract  ← the extensibility seam
    BinaryType.php
    SingleChoiceType.php
    MultipleChoiceType.php
    NumberInputType.php
    TextInputType.php
    QuestionTypeRegistry.php
  Services/              QuizEvaluator (scoring), AnswerFormatter (presentation)
  Providers/             QuestionTypeServiceProvider — single source of truth for which types exist

resources/views/
  layouts/app.blade.php
  quizzes/{index,create,show,edit}.blade.php
  questions/
    create.blade.php       wrapper that pulls in the type-specific editor
    edit.blade.php
    _common_fields.blade.php
    editors/               one file per type — the editor UI
    types/                 one file per type — the attempt UI
  attempts/{start,result}.blade.php

database/migrations/   quizzes, questions, options, attempts, answers
```

## Adding a new question type — TL;DR

1. Implement `App\QuestionTypes\Contracts\QuestionTypeContract`.
2. Add `resources/views/questions/editors/{key}.blade.php` (editor UI).
3. Add `resources/views/questions/types/{key}.blade.php` (attempt UI).
4. Append the class to `App\Providers\QuestionTypeServiceProvider::$types`.

That's all. Validation, scoring, persistence, the editor dropdown, and the attempt page all auto-discover the new type via the registry.

For deeper rationale see `docs/ARCHITECTURE.md`.

## Documentation

- `docs/ARCHITECTURE.md` — design decisions and how extensibility works in practice
- `docs/AI_USAGE.md` — how AI tooling was used during development, prompts, and corrections
