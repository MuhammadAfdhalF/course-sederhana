<?php

namespace App\Http\Controllers;

use App\Models\Module;

class ModuleController extends Controller
{
    public function show(string $id)
    {
        $module = Module::with('course')
            ->where('status', 'active')
            ->findOrFail($id);

        return view('modules.show', compact('module'));
    }
}