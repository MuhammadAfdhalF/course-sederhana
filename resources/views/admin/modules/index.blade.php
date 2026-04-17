@extends('layouts.admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-3xl font-bold">Modules</h1>
        <p class="text-gray-600">Daftar data module</p>
    </div>
    <a href="{{ route('admin.modules.create') }}"
        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        + Tambah Module
    </a>
</div>

@if(session('success'))
<div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded-lg">
    {{ session('success') }}
</div>
@endif

<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-3">No</th>
                <th class="px-4 py-3">Course</th>
                <th class="px-4 py-3">Title</th>
                <th class="px-4 py-3">Order</th>
                <th class="px-4 py-3">Type</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($modules as $module)
            <tr class="border-t">
                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                <td class="px-4 py-3">{{ $module->course?->title }}</td>
                <td class="px-4 py-3">{{ $module->title }}</td>
                <td class="px-4 py-3">{{ $module->module_order }}</td>
                <td class="px-4 py-3">{{ ucfirst($module->material_type) }}</td>
                <td class="px-4 py-3">
                    <span class="px-3 py-1 rounded-full text-sm {{ $module->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ ucfirst($module->status) }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex gap-2">
                        <a href="{{ route('admin.modules.edit', $module->id) }}"
                            class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                            Edit
                        </a>

                        <form action="{{ route('admin.modules.destroy', $module->id) }}" method="POST"
                            onsubmit="return confirm('Yakin hapus module ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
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
                    Belum ada data module.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection