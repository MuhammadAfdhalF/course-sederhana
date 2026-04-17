<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FreeTestAttempt extends Model
{
    protected $fillable = [
        'free_test_id',
        'participant_name',
        'total_auto_score',
        'total_manual_score',
        'total_final_score',
        'manual_check_status',
        'submitted_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    public function freeTest()
    {
        return $this->belongsTo(FreeTest::class);
    }

    public function answers()
    {
        return $this->hasMany(FreeTestAnswer::class, 'attempt_id');
    }
}