<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FreeTestAnswer extends Model
{
    protected $fillable = [
        'attempt_id',
        'question_id',
        'selected_option',
        'essay_answer',
        'is_correct',
        'auto_score',
        'manual_score',
        'final_score',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'reviewed_at' => 'datetime',
    ];

    public function attempt()
    {
        return $this->belongsTo(FreeTestAttempt::class, 'attempt_id');
    }

    public function question()
    {
        return $this->belongsTo(FreeTestQuestion::class, 'question_id');
    }
}