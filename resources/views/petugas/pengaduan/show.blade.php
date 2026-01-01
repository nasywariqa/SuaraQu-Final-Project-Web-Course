@extends('layouts.petugas')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="pb-4 mb-6 border-b border-black flex items-center justify-between">
    <h1 class="text-2xl font-bold">
        <span class="text-[#4e6a30]">Detail Pengaduan #{{ $pengaduan->id }}</span>
    </h1>
    <a href="{{ route('petugas.pengaduan.index') }}" class="px-4 py-2 rounded bg-gray-100 hover:bg-gray-200">
        Kembali
    </a>
</div>

@if (session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
@endif
@if (session('warning'))
    <div class="mb-4 p-4 bg-yellow-100 text-yellow-700 rounded">{{ session('warning') }}</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Info Pengaduan --}}
    <div class="lg:col-span-2 bg-white rounded-lg shadow p-6 space-y-3">
        <div>
            <p class="text-sm text-gray-500">Judul</p>
            <p class="font-semibold">{{ $pengaduan->judul }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Kategori</p>
            <p class="font-semibold">{{ $pengaduan->kategori?->nama_kategori ?? '-' }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Deskripsi</p>
            <p class="text-gray-700 whitespace-pre-line">{{ $pengaduan->deskripsi }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Lokasi</p>
            <p class="text-gray-700">{{ $pengaduan->lokasi ?? '-' }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Status</p>
            <p class="font-semibold">{{ $pengaduan->status }}</p>
        </div>

        {{-- Lampiran --}}
        <div>
            <p class="text-sm text-gray-500 mb-2">Lampiran</p>
            @if($pengaduan->lampirans->count())
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($pengaduan->lampirans as $l)
                        <a href="{{ asset('storage/' . $l->file_path) }}" target="_blank">
                            <img src="{{ asset('storage/' . $l->file_path) }}"
                                 class="w-full h-28 object-cover rounded border">
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-sm">Tidak ada lampiran.</p>
            @endif
        </div>
    </div>

    {{-- Panel Aksi --}}
    <div class="bg-white rounded-lg shadow p-6 space-y-6">

        {{-- Pelapor --}}
        <div>
            <p class="text-sm text-gray-500">Pelapor</p>
            <p class="font-semibold">{{ $pengaduan->user->name }}</p>
            <p class="text-sm text-gray-600">{{ $pengaduan->user->email }}</p>
            <p class="text-sm text-gray-600">NIK: {{ $pengaduan->user->profile?->nik ?? '-' }}</p>
            <p class="text-sm text-gray-600">No HP: {{ $pengaduan->user->profile?->no_hp ?? '-' }}</p>
        </div>

        {{-- Update Status --}}
        <div>
            <p class="text-sm text-gray-500 mb-2">Update Status (berurutan)</p>

            <form method="POST" action="{{ route('petugas.pengaduan.status', $pengaduan) }}" class="space-y-2">
                @csrf
                @method('PATCH')

                @php
                    $next = match($pengaduan->status) {
                        'belum_divalidasi' => 'sudah_divalidasi',
                        'sudah_divalidasi' => 'diproses',
                        'diproses' => 'selesai',
                        default => null
                    };
                @endphp

                @if($next)
                    <input type="hidden" name="status" value="{{ $next }}">
                    <button class="w-full px-4 py-2 rounded bg-gradient-to-r from-[#4e6a30] to-[#bcec87] text-white font-semibold">
                        Set status: {{ $next }}
                    </button>
                    <p class="text-xs text-gray-500">
                        Catatan: untuk status <b>selesai</b>, tanggapan final harus ada.
                    </p>
                @else
                    <p class="text-sm text-gray-500">Pengaduan sudah selesai.</p>
                @endif
            </form>
        </div>

        {{-- Tanggapan Final --}}
        <div>
            <p class="text-sm text-gray-500 mb-2">Tanggapan Final</p>

            <form method="POST" action="{{ route('petugas.pengaduan.tanggapan', $pengaduan) }}" class="space-y-2">
                @csrf
                <textarea name="isi_tanggapan" rows="5"
                          class="w-full border rounded px-3 py-2"
                          placeholder="Tulis tanggapan final..."
                          required>{{ old('isi_tanggapan', $pengaduan->tanggapan?->isi_tanggapan ?? '') }}</textarea>

                <button class="w-full px-4 py-2 rounded bg-gray-900 text-white font-semibold hover:bg-black">
                    Simpan Tanggapan
                </button>

                @if($pengaduan->tanggapan)
                    <p class="text-xs text-gray-500">
                        Terakhir diperbarui: {{ $pengaduan->tanggapan->updated_at->format('d M Y H:i') }}
                    </p>
                @endif
            </form>
        </div>

    </div>
</div>
@endsection
