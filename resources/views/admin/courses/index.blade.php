@extends('layouts.admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-3xl font-bold">Courses</h1>
        <p class="text-gray-600">Daftar data course</p>
    </div>
    <button onclick="openCreateModal()"
        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        + Tambah Course
    </button>
</div>

@if(session('success'))
<div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded-lg">
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="mb-4 bg-red-100 text-red-700 px-4 py-3 rounded-lg">
    <ul class="list-disc ml-5">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-3">No</th>
                <th class="px-4 py-3">Thumbnail</th>
                <th class="px-4 py-3">Title</th>
                <th class="px-4 py-3">Category</th>
                <th class="px-4 py-3">Level</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courses as $course)
            <tr class="border-t">
                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                <td class="px-4 py-3">
                    @if($course->thumbnail)
                    <img
                        src="{{ asset('storage/' . $course->thumbnail) }}"
                        alt="{{ $course->title }}"
                        class="w-20 h-14 object-cover rounded-lg border">
                    @else
                    <span class="text-sm text-gray-400">No Image</span>
                    @endif
                </td>
                <td class="px-4 py-3">{{ $course->title }}</td>
                <td class="px-4 py-3">{{ $course->category }}</td>
                <td class="px-4 py-3">{{ $course->level }}</td>
                <td class="px-4 py-3">
                    <span class="px-3 py-1 rounded-full text-sm {{ $course->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ ucfirst($course->status) }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex gap-2">
                        <button
                            type="button"
                            onclick='openEditModal(
                                        {{ $course->id }},
                                        @json($course->title),
                                        @json($course->category),
                                        @json($course->level),
                                        @json($course->description),
                                        @json($course->status),
                                        @json($course->thumbnail)
                                    )'
                            class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                            Edit
                        </button>

                        <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST"
                            onsubmit="return confirm('Yakin hapus course ini?')">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                    Belum ada data course.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Create Modal -->
<div id="createModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between px-6 py-4 border-b">
            <h2 class="text-xl font-bold">Tambah Course</h2>
            <button type="button" onclick="closeCreateModal()" class="text-gray-500 hover:text-black text-2xl">
                &times;
            </button>
        </div>

        <form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf

            <div>
                <label class="block mb-2 font-medium">Title</label>
                <input
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    class="w-full border rounded-lg px-4 py-2">
            </div>

            <div>
                <label class="block mb-2 font-medium">Category</label>
                <input
                    type="text"
                    name="category"
                    value="{{ old('category') }}"
                    class="w-full border rounded-lg px-4 py-2">
            </div>

            <div>
                <label class="block mb-2 font-medium">Level</label>
                <select name="level" class="w-full border rounded-lg px-4 py-2">
                    <option value="">-- Pilih Level --</option>
                    <option value="beginner">Beginner</option>
                    <option value="intermediate">Intermediate</option>
                    <option value="advanced">Advanced</option>
                </select>
            </div>

            <div>
                <label class="block mb-2 font-medium">Thumbnail</label>
                <input
                    type="file"
                    name="thumbnail"
                    class="w-full border rounded-lg px-4 py-2 bg-white">
                <p class="text-sm text-gray-500 mt-1">Format: jpg, jpeg, png, webp. Maksimal 2MB.</p>
            </div>

            <div>
                <label class="block mb-2 font-medium">Description</label>
                <textarea
                    name="description"
                    id="create_description"
                    rows="8"
                    class="w-full border rounded-lg px-4 py-2">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block mb-2 font-medium">Preview</label>
                <div id="create_description_preview" class="rich-content border rounded-lg p-4 bg-gray-50 min-h-[150px]">
                    <span class="text-gray-400">Preview description akan tampil di sini...</span>
                </div>
            </div>

            <div>
                <label class="block mb-2 font-medium">Status</label>
                <select name="status" class="w-full border rounded-lg px-4 py-2">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div class="flex gap-3">
                <button
                    type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                    Simpan
                </button>
                <button
                    type="button"
                    onclick="closeCreateModal()"
                    class="bg-gray-300 text-gray-800 px-5 py-2 rounded-lg hover:bg-gray-400">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between px-6 py-4 border-b">
            <h2 class="text-xl font-bold">Edit Course</h2>
            <button type="button" onclick="closeEditModal()" class="text-gray-500 hover:text-black text-2xl">
                &times;
            </button>
        </div>

        <form id="editCourseForm" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-2 font-medium">Title</label>
                <input
                    type="text"
                    name="title"
                    id="edit_title"
                    class="w-full border rounded-lg px-4 py-2">
            </div>

            <div>
                <label class="block mb-2 font-medium">Category</label>
                <input
                    type="text"
                    name="category"
                    id="edit_category"
                    class="w-full border rounded-lg px-4 py-2">
            </div>

            <div>
                <label class="block mb-2 font-medium">Level</label>
                <select name="level" id="edit_level" class="w-full border rounded-lg px-4 py-2">
                    <option value="">-- Pilih Level --</option>
                    <option value="beginner">Beginner</option>
                    <option value="intermediate">Intermediate</option>
                    <option value="advanced">Advanced</option>
                </select>
            </div>

            <div>
                <label class="block mb-2 font-medium">Thumbnail</label>

                <div class="mb-3">
                    <img
                        id="edit_thumbnail_preview"
                        src=""
                        alt="Thumbnail Preview"
                        class="w-40 h-28 object-cover rounded-lg border hidden">
                    <p id="edit_no_thumbnail" class="text-sm text-gray-400">No image</p>
                </div>

                <input
                    type="file"
                    name="thumbnail"
                    class="w-full border rounded-lg px-4 py-2 bg-white">
                <p class="text-sm text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti gambar.</p>
            </div>

            <div>
                <label class="block mb-2 font-medium">Description</label>
                <textarea
                    name="description"
                    id="edit_description"
                    rows="8"
                    class="w-full border rounded-lg px-4 py-2"></textarea>
            </div>

            <div>
                <label class="block mb-2 font-medium">Preview</label>
                <div id="edit_description_preview" class="rich-content border rounded-lg p-4 bg-gray-50 min-h-[150px]">
                    <span class="text-gray-400">Preview description akan tampil di sini...</span>
                </div>
            </div>

            <div>
                <label class="block mb-2 font-medium">Status</label>
                <select name="status" id="edit_status" class="w-full border rounded-lg px-4 py-2">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div class="flex gap-3">
                <button
                    type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                    Update
                </button>
                <button
                    type="button"
                    onclick="closeEditModal()"
                    class="bg-gray-300 text-gray-800 px-5 py-2 rounded-lg hover:bg-gray-400">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<script>
    let createEditor;
    let editEditor;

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

    function editorConfig() {
        return {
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
        };
    }

    function updateCreatePreview() {
        const preview = document.getElementById('create_description_preview');
        if (createEditor) {
            const data = createEditor.getData();
            preview.innerHTML = data || '<span class="text-gray-400">Preview description akan tampil di sini...</span>';
        }
    }

    function updateEditPreview() {
        const preview = document.getElementById('edit_description_preview');
        if (editEditor) {
            const data = editEditor.getData();
            preview.innerHTML = data || '<span class="text-gray-400">Preview description akan tampil di sini...</span>';
        }
    }

    function initCreateEditor() {
        if (!createEditor) {
            ClassicEditor
                .create(document.querySelector('#create_description'), editorConfig())
                .then(editor => {
                    createEditor = editor;

                    createEditor.model.document.on('change:data', () => {
                        updateCreatePreview();
                    });

                    updateCreatePreview();
                })
                .catch(error => {
                    console.error(error);
                });
        } else {
            updateCreatePreview();
        }
    }

    function openCreateModal() {
        const modal = document.getElementById('createModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        setTimeout(() => {
            initCreateEditor();
        }, 100);
    }

    function closeCreateModal() {
        const modal = document.getElementById('createModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openEditModal(id, title, category, level, description, status, thumbnail) {
        const modal = document.getElementById('editModal');
        const form = document.getElementById('editCourseForm');

        form.action = `/admin/courses/${id}`;

        document.getElementById('edit_title').value = title ?? '';
        document.getElementById('edit_category').value = category ?? '';
        document.getElementById('edit_level').value = level ?? '';
        document.getElementById('edit_status').value = status ?? 'active';

        const previewImage = document.getElementById('edit_thumbnail_preview');
        const noThumbnail = document.getElementById('edit_no_thumbnail');

        if (thumbnail) {
            previewImage.src = `/storage/${thumbnail}`;
            previewImage.classList.remove('hidden');
            noThumbnail.classList.add('hidden');
        } else {
            previewImage.src = '';
            previewImage.classList.add('hidden');
            noThumbnail.classList.remove('hidden');
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        setTimeout(() => {
            if (!editEditor) {
                ClassicEditor
                    .create(document.querySelector('#edit_description'), editorConfig())
                    .then(editor => {
                        editEditor = editor;
                        editEditor.setData(description ?? '');

                        editEditor.model.document.on('change:data', () => {
                            updateEditPreview();
                        });

                        updateEditPreview();
                    })
                    .catch(error => {
                        console.error(error);
                    });
            } else {
                editEditor.setData(description ?? '');
                updateEditPreview();
            }
        }, 100);
    }

    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection