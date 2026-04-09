<?php

namespace App\Models;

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
        'body',
        'image_path',
        'video_url',
        'marks',
        'order',
    ];

    // Supported question types — extensible: add new types here and register an Evaluator.
    public const TYPES = [
        'binary'          => 'Binary (Yes/No)',
        'single_choice'   => 'Single Choice',
        'multiple_choice' => 'Multiple Choice',
        'number_input'    => 'Number Input',
        'text_input'      => 'Text Input',
    ];

    // Types that use option records
    public const OPTION_BASED_TYPES = ['binary', 'single_choice', 'multiple_choice'];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(Option::class)->orderBy('order');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    public function isOptionBased(): bool
    {
        return in_array($this->type, self::OPTION_BASED_TYPES);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? asset('storage/' . $this->image_path) : null;
    }
}
