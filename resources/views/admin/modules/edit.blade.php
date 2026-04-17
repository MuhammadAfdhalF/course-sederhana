@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold">Edit Module</h1>
    <p class="text-gray-600">Form edit module pembelajaran</p>
</div>

@if($errors->any())
<div class="mb-4 bg-red-100 text-red-700 px-4 py-3 rounded-lg">
    <ul class="list-disc ml-5">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="bg-white rounded-2xl shadow p-6">
    <form action="{{ route('admin.modules.update', $module->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block mb-2 font-medium">Course</label>
            <select name="course_id" class="w-full border rounded-lg px-4 py-2">
                <option value="">-- Pilih Course --</option>
                @foreach($courses as $course)
                <option value="{{ $course->id }}" {{ old('course_id', $module->course_id) == $course->id ? 'selected' : '' }}>
                    {{ $course->title }}
                </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block mb-2 font-medium">Title</label>
            <input type="text" name="title" value="{{ old('title', $module->title) }}"
                class="w-full border rounded-lg px-4 py-2">
        </div>

        <div>
            <label class="block mb-2 font-medium">Overview</label>
            <textarea name="overview" rows="4"
                class="w-full border rounded-lg px-4 py-2">{{ old('overview', $module->overview) }}</textarea>
        </div>

        <div>
            <label class="block mb-2 font-medium">Material Type</label>
            <select name="material_type" class="w-full border rounded-lg px-4 py-2">
                <option value="text" {{ old('material_type', $module->material_type) == 'text' ? 'selected' : '' }}>Text</option>
                <option value="video" {{ old('material_type', $module->material_type) == 'video' ? 'selected' : '' }}>Video</option>
                <option value="mixed" {{ old('material_type', $module->material_type) == 'mixed' ? 'selected' : '' }}>Mixed</option>
            </select>
        </div>

        <div>
            <label class="block mb-2 font-medium">Material Text</label>
            <textarea name="material_text" id="material_text" rows="10"
                class="w-full border rounded-lg px-4 py-2">{{ old('material_text', $module->material_text) }}</textarea>
        </div>

        <div>
            <label class="block mb-2 font-medium">Material Video URL</label>
            <input type="text" name="material_video_url" value="{{ old('material_video_url', $module->material_video_url) }}"
                class="w-full border rounded-lg px-4 py-2">
        </div>

        <div>
            <label class="block mb-2 font-medium">Module Order</label>
            <input type="number" name="module_order" min="1" value="{{ old('module_order', $module->module_order) }}"
                class="w-full border rounded-lg px-4 py-2">
        </div>

        <div>
            <label class="block mb-2 font-medium">Status</label>
            <select name="status" class="w-full border rounded-lg px-4 py-2">
                <option value="active" {{ old('status', $module->status) == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status', $module->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                Update
            </button>
            <a href="{{ route('admin.modules.index') }}"
                class="bg-gray-300 text-gray-800 px-5 py-2 rounded-lg hover:bg-gray-400">
                Kembali
            </a>
        </div>
    </form>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    function MyUploadAdapter(loader) {
        this.loader = loader;
    }

    MyUploadAdapter.prototype.upload = function() {
        return this.loader.file.then(file => new Promise((resolve, reject) => {
            const data = new FormData();
            data.append('upload', file);
            data.append('_token', '{{ csrf_token() }}');

            fetch("{{ route('admin.editor.upload') }}", {
                    method: 'POST',
                    body: data
                })
                .then(response => response.json())
                .then(result => {
                    if (result.url) {
                        resolve({
                            default: result.url
                        });
                    } else {
                        reject('Upload gagal');
                    }
                })
                .catch(error => {
                    reject(error);
                });
        }));
    };

    function MyCustomUploadAdapterPlugin(editor) {
        editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
            return new MyUploadAdapter(loader);
        };
    }

    ClassicEditor
        .create(document.querySelector('#material_text'), {
            extraPlugins: [MyCustomUploadAdapterPlugin],
            toolbar: [
                'heading',
                '|',
                'bold', 'italic', 'link',
                '|',
                'bulletedList', 'numberedList',
                '|',
                'insertTable', 'blockQuote', 'imageUpload',
                '|',
                'undo', 'redo'
            ]
        })
        .catch(error => {
            console.error(error);
        });
</script>
@endsection