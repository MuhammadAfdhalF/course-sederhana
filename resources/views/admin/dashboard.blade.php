@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold">Admin Dashboard</h1>
        <p class="text-gray-600">Kelola course, module, free test, dan soal.</p>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-xl font-semibold mb-2">Courses</h2>
            <p class="text-gray-500">Manajemen data course.</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-xl font-semibold mb-2">Modules</h2>
            <p class="text-gray-500">Manajemen module per course.</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-xl font-semibold mb-2">Free Tests</h2>
            <p class="text-gray-500">Manajemen free test dan soal.</p>
        </div>
    </div>
@endsection