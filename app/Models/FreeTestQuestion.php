<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FreeTestQuestion extends Model
{
    protected $fillable = [
        'free_test_id',
        'question_type',
        'question_text',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_option',
        'score_weight',
        'question_order',
        'status',
    ];

    public function freeTest()
    {
        return $this->belongsTo(FreeTest::class);
    }

    public function answers()
    {
        return $this->hasMany(FreeTestAnswer::class, 'question_id');
    }
}