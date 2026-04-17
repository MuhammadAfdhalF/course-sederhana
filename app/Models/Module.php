<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'overview',
        'material_type',
        'material_text',
        'material_video_url',
        'module_order',
        'status',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}