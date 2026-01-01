@extends('layouts.admin')

@section('title', 'Kategori Aduan')

@section('content')
<div class="pb-4 mb-6 border-b border-black flex items-center justify-between">
    <h1 class="text-2xl font-bold">
        <span class="text-[#4e6a30]">Kategori Aduan</span>
    </h1>
    <a href="{{ route('admin.kategori.create') }}"
       class="px-4 py-2 rounded bg-gradient-to-r from-[#4e6a30] to-[#bcec87] text-white font-semibold">
        + Tambah
    </a>
</div>

@if (session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold">Nama</th>
                    <th class="text-left px-4 py-3 font-semibold">Deskripsi</th>
                    <th class="text-left px-4 py-3 font-semibold w-48">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $kategori)
                    <tr class="border-t">
                        <td class="px-4 py-3 font-medium">{{ $kategori->nama_kategori }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $kategori->deskripsi ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.kategori.edit', $kategori) }}"
                                   class="px-3 py-1 rounded bg-gray-100 hover:bg-gray-200">
                                    Edit
                                </a>

                                <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST"
                                      onsubmit="return cphponfirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1 rounded bg-red-100 hover:bg-red-200 text-red-700">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-gray-500">
                            Belum ada kategori.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 border-t">
        {{ $kategoris->links() }}
    </div>
</div>
@endsection
