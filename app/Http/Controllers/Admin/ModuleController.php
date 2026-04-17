<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::with('course')->latest()->get();
        return view('admin.modules.index', compact('modules'));
    }

    public function create()
    {
        $courses = Course::where('status', 'active')->orderBy('title')->get();
        return view('admin.modules.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'overview' => 'nullable|string',
            'material_type' => 'required|string',
            'material_text' => 'nullable|string',
            'material_video_url' => 'nullable|string|max:255',
            'module_order' => 'required|integer|min:1',
            'status' => 'required|string',
        ]);

        Module::create([
            'course_id' => $request->course_id,
            'title' => $request->title,
            'overview' => $request->overview,
            'material_type' => $request->material_type,
            'material_text' => $request->material_text,
            'material_video_url' => $request->material_video_url,
            'module_order' => $request->module_order,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.modules.index')->with('success', 'Module berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        return redirect()->route('admin.modules.index');
    }

    public function edit(string $id)
    {
        $module = Module::findOrFail($id);
        $courses = Course::where('status', 'active')->orderBy('title')->get();

        return view('admin.modules.edit', compact('module', 'courses'));
    }

    public function update(Request $request, string $id)
    {
        $module = Module::findOrFail($id);

        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'overview' => 'nullable|string',
            'material_type' => 'required|string',
            'material_text' => 'nullable|string',
            'material_video_url' => 'nullable|string|max:255',
            'module_order' => 'required|integer|min:1',
            'status' => 'required|string',
        ]);

        $module->update([
            'course_id' => $request->course_id,
            'title' => $request->title,
            'overview' => $request->overview,
            'material_type' => $request->material_type,
            'material_text' => $request->material_text,
            'material_video_url' => $request->material_video_url,
            'module_order' => $request->module_order,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.modules.index')->with('success', 'Module berhasil diupdate.');
    }

    public function destroy(string $id)
    {
        $module = Module::findOrFail($id);
        $module->delete();

        return redirect()->route('admin.modules.index')->with('success', 'Module berhasil dihapus.');
    }
}
