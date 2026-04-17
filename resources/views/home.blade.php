@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-2xl shadow p-8">
        <h2 class="text-3xl font-bold text-blue-600 mb-4">Welcome to Queens English</h2>
        <p class="text-gray-600 mb-6">
            Platform sederhana untuk menampilkan course, module, dan free test.
        </p>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-blue-50 p-6 rounded-xl shadow-sm">
                <h3 class="text-xl font-semibold mb-2">Courses</h3>
                <p class="text-gray-600">Lihat daftar course yang tersedia.</p>
            </div>

            <div class="bg-green-50 p-6 rounded-xl shadow-sm">
                <h3 class="text-xl font-semibold mb-2">Modules</h3>
                <p class="text-gray-600">Pelajari module di setiap course.</p>
            </div>

            <div class="bg-yellow-50 p-6 rounded-xl shadow-sm">
                <h3 class="text-xl font-semibold mb-2">Free Test</h3>
                <p class="text-gray-600">Coba soal pilihan ganda dan essay.</p>
            </div>
        </div>
    </div>
@endsection