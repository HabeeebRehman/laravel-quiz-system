<?php

namespace App\Models;

use App\QuestionTypes\Contracts\QuestionTypeContract;
use App\QuestionTypes\QuestionTypeRegistry;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'type',
        'body',          // rich text / HTML
        'image_path',    // relative path on the public disk
        'video_url',     // YouTube / external URL
        'marks',
        'position',
        'correct_answer', // used by inline-answer types (number/text)
    ];

    protected $casts = [
        'marks' => 'integer',
        'position' => 'integer',
    ];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(Option::class)->orderBy('position');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    /**
     * Resolve the QuestionType strategy for this question.
     *
     * Cached per-instance so repeated lookups don't bounce through the
     * container, but resolved lazily so partially-hydrated questions
     * (e.g. during seeding) stay cheap.
     */
    public function questionType(): QuestionTypeContract
    {
        return app(QuestionTypeRegistry::class)->get($this->type);
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? asset('storage/'.$this->image_path) : null;
    }
}
