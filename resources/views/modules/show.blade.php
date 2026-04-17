@extends('layouts.app')

@section('content')
<div class="mb-6">
    <a href="{{ route('courses.show', $module->course->id) }}"
        class="text-blue-600 hover:underline">
        ← Back to Course
    </a>
</div>

<div class="bg-white rounded-2xl shadow p-8">
    <div class="mb-6">
        <p class="text-sm text-gray-500 mb-2">{{ $module->course->title }}</p>
        <h1 class="text-3xl font-bold">{{ $module->title }}</h1>
    </div>

    @if($module->overview)
    <div class="mb-6">
        <h2 class="text-xl font-bold mb-2">Overview</h2>
        <p class="text-gray-600">{{ $module->overview }}</p>
    </div>
    @endif

    @if($module->material_video_url)
    <div class="mb-6">
        <h2 class="text-xl font-bold mb-2">Video</h2>
        <a href="{{ $module->material_video_url }}" target="_blank"
            class="text-blue-600 hover:underline">
            Open Video Material
        </a>
    </div>
    @endif

    <div>
        <h2 class="text-xl font-bold mb-4">Learning Material</h2>
        <div class="rich-content max-w-none">
            {!! $module->material_text !!}
        </div>
    </div>
</div>
@endsection