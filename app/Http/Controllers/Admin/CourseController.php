<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::latest()->get();
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return redirect()->route('admin.courses.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'level' => 'nullable|string|max:255',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
            'status' => 'required|string',
        ]);

        $thumbnailPath = null;

        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('courses', 'public');
        }

        Course::create([
            'title' => $request->title,
            'category' => $request->category,
            'level' => $request->level,
            'thumbnail' => $thumbnailPath,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.courses.index')->with('success', 'Course berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        return redirect()->route('admin.courses.index');
    }

    public function edit(string $id)
    {
        return redirect()->route('admin.courses.index');
    }

    public function update(Request $request, string $id)
    {
        $course = Course::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'level' => 'nullable|string|max:255',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
            'status' => 'required|string',
        ]);

        $thumbnailPath = $course->thumbnail;

        if ($request->hasFile('thumbnail')) {
            if ($course->thumbnail && Storage::disk('public')->exists($course->thumbnail)) {
                Storage::disk('public')->delete($course->thumbnail);
            }

            $thumbnailPath = $request->file('thumbnail')->store('courses', 'public');
        }

        $course->update([
            'title' => $request->title,
            'category' => $request->category,
            'level' => $request->level,
            'thumbnail' => $thumbnailPath,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.courses.index')->with('success', 'Course berhasil diupdate.');
    }

    public function destroy(string $id)
    {
        $course = Course::findOrFail($id);

        if ($course->thumbnail && Storage::disk('public')->exists($course->thumbnail)) {
            Storage::disk('public')->delete($course->thumbnail);
        }

        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', 'Course berhasil dihapus.');
    }
}
