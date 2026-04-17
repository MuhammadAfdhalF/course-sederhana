@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow overflow-hidden">
    @if($course->thumbnail)
    <img src="{{ asset('storage/' . $course->thumbnail) }}"
        alt="{{ $course->title }}"
        class="w-full h-72 object-cover">
    @endif

    <div class="p-8">
        <h1 class="text-4xl font-bold text-blue-700 mb-4">{{ $course->title }}</h1>

        <div class="flex gap-3 mb-8">
            @if($course->level)
            <span class="px-3 py-1 text-sm rounded-full bg-yellow-100 text-yellow-700">
                {{ ucfirst($course->level) }}
            </span>
            @endif

            @if($course->category)
            <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-700">
                {{ $course->category }}
            </span>
            @endif
        </div>

        <div class="mb-10">
            <h2 class="text-2xl font-bold mb-4">Course Overview</h2>
            <div class="rich-content max-w-none">
                {!! $course->description !!}
            </div>
        </div>

        <div>
            <h2 class="text-2xl font-bold mb-4">Course Syllabus</h2>

            <div class="space-y-3">
                @forelse($course->modules as $module)
                <a href="{{ route('modules.show', $module->id) }}"
                    class="block border rounded-xl px-4 py-4 hover:bg-gray-50 transition">
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="font-semibold">
                                Module {{ $module->module_order }}: {{ $module->title }}
                            </h3>
                            @if($module->overview)
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $module->overview }}
                            </p>
                            @endif
                        </div>
                        <span class="text-blue-600 font-medium">Open</span>
                    </div>
                </a>
                @empty
                <div class="text-gray-500">Belum ada module untuk course ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection