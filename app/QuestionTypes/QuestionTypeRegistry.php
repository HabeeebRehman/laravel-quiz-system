<?php

namespace App\QuestionTypes;

use App\QuestionTypes\Contracts\QuestionTypeContract;
use InvalidArgumentException;

/**
 * Registry of all available question types.
 *
 * Bound as a singleton in the service container. Question types are
 * registered in QuestionTypeServiceProvider::boot(). Code throughout
 * the application looks types up here rather than hardcoding switch
 * statements per type.
 */
class QuestionTypeRegistry
{
    /** @var array<string, QuestionTypeContract> */
    protected array $types = [];

    public function register(QuestionTypeContract $type): void
    {
        $this->types[$type->key()] = $type;
    }

    public function get(string $key): QuestionTypeContract
    {
        if (! isset($this->types[$key])) {
            throw new InvalidArgumentException("Unknown question type: {$key}");
        }

        return $this->types[$key];
    }

    public function has(string $key): bool
    {
        return isset($this->types[$key]);
    }

    /** @return array<string, QuestionTypeContract> */
    public function all(): array
    {
        return $this->types;
    }

    /**
     * Returns [key => label] suitable for a <select> in the editor.
     *
     * @return array<string, string>
     */
    public function options(): array
    {
        $out = [];
        foreach ($this->types as $key => $type) {
            $out[$key] = $type->label();
        }
        return $out;
    }
}
