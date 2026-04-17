<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\ModuleController as AdminModuleController;
use App\Http\Controllers\Admin\EditorUploadController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ModuleController;

Route::get('/', function () {
    return view('home');
});

Route::get('/admin', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::post('/admin/editor/upload', [EditorUploadController::class, 'upload'])->name('admin.editor.upload');

Route::resource('/admin/courses', AdminCourseController::class)->names('admin.courses');
Route::resource('/admin/modules', AdminModuleController::class)->names('admin.modules');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{id}', [CourseController::class, 'show'])->name('courses.show');

Route::get('/modules/{id}', [ModuleController::class, 'show'])->name('modules.show');

Route::get('/free-tests', function () {
    return '<h1>Free Tests Page</h1>';
});
