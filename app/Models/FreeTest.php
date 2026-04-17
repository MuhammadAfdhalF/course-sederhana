<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FreeTest extends Model
{
    protected $fillable = [
        'title',
        'category',
        'description',
        'duration_minutes',
        'status',
    ];

    public function questions()
    {
        return $this->hasMany(FreeTestQuestion::class);
    }

    public function attempts()
    {
        return $this->hasMany(FreeTestAttempt::class);
    }
}