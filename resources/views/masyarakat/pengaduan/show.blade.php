@extends('layouts.masyarakat')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="pb-4 mb-6 border-b border-black flex items-center justify-between">
    <h1 class="text-2xl font-bold">
        <span class="text-[#4e6a30]">Detail Pengaduan #{{ $pengaduan->id }}</span>
    </h1>

    <a href="{{ route('masyarakat.riwayat') }}"
       class="px-4 py-2 rounded bg-gray-100 hover:bg-gray-200">
        Kembali
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2 bg-white rounded-lg shadow p-6 space-y-4">

        <div>
            <p class="text-sm text-gray-500">Tanggal</p>
            <p class="font-semibold">{{ $pengaduan->created_at->format('d M Y H:i') }}</p>
        </div>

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

    <div class="bg-white rounded-lg shadow p-6 space-y-6">

        <div>
            <p class="text-sm text-gray-500">Status</p>
            <span class="inline-block mt-2 px-3 py-1 rounded bg-gray-100">
                {{ $pengaduan->status }}
            </span>
        </div>

        <div class="border-t pt-4">
            <p class="text-sm text-gray-500 mb-2">Tanggapan Petugas</p>

            @if($pengaduan->tanggapan)
                <div class="p-3 bg-gray-50 rounded">
                    <p class="text-gray-800 whitespace-pre-line">
                        {{ $pengaduan->tanggapan->isi_tanggapan }}
                    </p>
                    <p class="text-xs text-gray-500 mt-2">
                        Diperbarui: {{ $pengaduan->tanggapan->updated_at->format('d M Y H:i') }}
                    </p>
                </div>
            @else
                <p class="text-gray-500 text-sm">
                    Belum ada tanggapan. Silakan tunggu petugas memproses pengaduan kamu.
                </p>
            @endif
        </div>

    </div>
</div>
@endsection
