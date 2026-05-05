<?php

namespace App\Providers;

use App\QuestionTypes\BinaryType;
use App\QuestionTypes\MultipleChoiceType;
use App\QuestionTypes\NumberInputType;
use App\QuestionTypes\QuestionTypeRegistry;
use App\QuestionTypes\SingleChoiceType;
use App\QuestionTypes\TextInputType;
use Illuminate\Support\ServiceProvider;

/**
 * Registers all available question types in a single, central place.
 *
 * To add a new question type:
 *   1. Implement App\QuestionTypes\Contracts\QuestionTypeContract
 *   2. Add the corresponding view partials under resources/views/questions/
 *   3. Append the class to the $types array below.
 *
 * No other change is required. Validation, scoring, storage, editor UI,
 * and attempt UI all dispatch through the registry.
 */
class QuestionTypeServiceProvider extends ServiceProvider
{
    /** @var array<int, class-string> */
    protected array $types = [
        BinaryType::class,
        SingleChoiceType::class,
        MultipleChoiceType::class,
        NumberInputType::class,
        TextInputType::class,
    ];

    public function register(): void
    {
        $this->app->singleton(QuestionTypeRegistry::class, function () {
            $registry = new QuestionTypeRegistry();
            foreach ($this->types as $class) {
                $registry->register(new $class());
            }
            return $registry;
        });
    }
}
