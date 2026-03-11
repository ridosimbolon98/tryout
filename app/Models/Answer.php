<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Answer extends Model
{
    protected $fillable = [
        'question_id',
        'option',
        'answer_text',
        'image_path',
        'is_correct',
        'score_value',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'score_value' => 'integer',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
