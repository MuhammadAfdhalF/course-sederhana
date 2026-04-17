<?php

namespace App\Http\Controllers;

use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::where('status', 'active')
            ->latest()
            ->get();

        return view('courses.index', compact('courses'));
    }

    public function show(string $id)
    {
        $course = Course::with(['modules' => function ($query) {
            $query->where('status', 'active')->orderBy('module_order');
        }])->where('status', 'active')->findOrFail($id);

        return view('courses.show', compact('course'));
    }
}
