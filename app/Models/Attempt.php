<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Attempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'participant_name', // optional, captured at start
        'score',            // computed total
        'max_score',        // sum of question marks at submission time
        'submitted_at',
    ];

    protected $casts = [
        'score' => 'float',
        'max_score' => 'float',
        'submitted_at' => 'datetime',
    ];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    public function percentage(): float
    {
        if (! $this->max_score) {
            return 0.0;
        }
        return round(($this->score / $this->max_score) * 100, 2);
    }
}
