@extends('layouts.petugas')

@section('title', 'Pengaduan Masuk')

@section('content')
<div class="pb-4 mb-6 border-b border-black flex items-center justify-between">
    <h1 class="text-2xl font-bold">
        <span class="text-[#4e6a30]">Pengaduan Masuk</span>
    </h1>
</div>

@if (session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
@endif
@if (session('warning'))
    <div class="mb-4 p-4 bg-yellow-100 text-yellow-700 rounded">{{ session('warning') }}</div>
@endif

<div class="bg-white rounded-lg shadow p-4 mb-4">
    <form method="GET" action="{{ route('petugas.pengaduan.index') }}" class="flex flex-col md:flex-row gap-3">
        <select name="status" class="w-full md:w-64 border rounded px-3 py-2">
            <option value="">-- Semua Status --</option>
            <option value="belum_divalidasi" @selected($status==='belum_divalidasi')>Belum divalidasi</option>
            <option value="sudah_divalidasi" @selected($status==='sudah_divalidasi')>Sudah divalidasi</option>
            <option value="diproses" @selected($status==='diproses')>Diproses</option>
            <option value="selesai" @selected($status==='selesai')>Selesai</option>
        </select>

        <div class="flex gap-2">
            <button class="px-4 py-2 rounded bg-gradient-to-r from-[#4e6a30] to-[#bcec87] text-white font-semibold">
                Filter
            </button>
            <a href="{{ route('petugas.pengaduan.index') }}" class="px-4 py-2 rounded bg-gray-100 hover:bg-gray-200">
                Reset
            </a>
        </div>
    </form>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold">Tanggal</th>
                    <th class="text-left px-4 py-3 font-semibold">Pelapor</th>
                    <th class="text-left px-4 py-3 font-semibold">Kategori</th>
                    <th class="text-left px-4 py-3 font-semibold">Judul</th>
                    <th class="text-left px-4 py-3 font-semibold">Status</th>
                    <th class="text-left px-4 py-3 font-semibold w-28">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduans as $p)
                    <tr class="border-t">
                        <td class="px-4 py-3">{{ $p->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3">{{ $p->user->name }}</td>
                        <td class="px-4 py-3">{{ $p->kategori?->nama_kategori ?? '-' }}</td>
                        <td class="px-4 py-3 font-medium">{{ $p->judul }}</td>
                        <td class="px-4 py-3">{{ $p->status }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('petugas.pengaduan.show', $p) }}"
                               class="px-3 py-1 rounded bg-gray-100 hover:bg-gray-200">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada pengaduan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 border-t">
        {{ $pengaduans->links() }}
    </div>
</div>
@endsection
