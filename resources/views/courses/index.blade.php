@extends('layouts.app')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold">Our Courses</h1>
        <p class="text-gray-600">Explore available learning programs.</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($courses as $course)
            <div class="bg-white rounded-2xl shadow overflow-hidden">
                @if($course->thumbnail)
                    <img src="{{ asset('storage/' . $course->thumbnail) }}"
                         alt="{{ $course->title }}"
                         class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">
                        No Image
                    </div>
                @endif

                <div class="p-5">
                    <div class="flex gap-2 mb-3">
                        @if($course->level)
                            <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">
                                {{ ucfirst($course->level) }}
                            </span>
                        @endif

                        @if($course->category)
                            <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                {{ $course->category }}
                            </span>
                        @endif
                    </div>

                    <h2 class="text-xl font-bold mb-3">{{ $course->title }}</h2>

                    <a href="{{ route('courses.show', $course->id) }}"
                       class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        View Detail
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl shadow p-6 text-center text-gray-500">
                Belum ada course tersedia.
            </div>
        @endforelse
    </div>
@endsection