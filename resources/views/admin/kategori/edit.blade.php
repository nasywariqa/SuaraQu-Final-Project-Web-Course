@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
<div class="pb-4 mb-6 border-b border-black">
    <h1 class="text-2xl font-bold">
        <span class="text-[#4e6a30]">Edit Kategori</span>
    </h1>
</div>

@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
        <ul class="list-disc pl-5 text-sm space-y-1">
            @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
@endif

<div class="bg-white rounded-lg shadow p-6 max-w-xl">
    <form method="POST" action="{{ route('admin.kategori.update', $kategori) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-1">Nama Kategori</label>
            <input name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                   class="w-full border rounded px-3 py-2" required>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Deskripsi (opsional)</label>
            <textarea name="deskripsi" rows="3"
                      class="w-full border rounded px-3 py-2">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
        </div>

        <div class="flex gap-2">
            <button class="px-4 py-2 rounded bg-gradient-to-r from-[#4e6a30] to-[#bcec87] text-white font-semibold">
                Update
            </button>
            <a href="{{ route('admin.kategori.index') }}" class="px-4 py-2 rounded bg-gray-100 hover:bg-gray-200">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
