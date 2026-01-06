@extends('layouts.masyarakat')

@section('title', 'Riwayat Pengaduan')

@section('content')
    <div class="pb-4 mb-6 border-b border-black">
        <h1 class="text-2xl font-bold">
            <span class="text-[#4e6a30]">Riwayat Pengaduan</span>
        </h1>

        @if (!empty($status))
            <p class="text-sm text-gray-600 mt-1">
                Filter: <span class="font-semibold">{{ $status }}</span>
                <a href="{{ route('masyarakat.riwayat') }}" class="text-blue-600 underline ml-2">Reset</a>
            </p>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 border-b">
            <p class="text-sm text-gray-600">
                Menampilkan {{ $pengaduans->total() }} pengaduan
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold">Tanggal</th>
                        <th class="text-left px-4 py-3 font-semibold">Judul</th>
                        <th class="text-left px-4 py-3 font-semibold">Kategori</th>
                        <th class="text-left px-4 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengaduans as $p)
                        <tr class="border-t">
                            <td class="px-4 py-3">{{ $p->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-3 font-medium">
                                <a href="{{ route('masyarakat.pengaduan.show', $p) }}" class="text-blue-700 underline">
                                    {{ $p->judul }}
                                </a>
                            </td>

                            <td class="px-4 py-3">{{ $p->kategori?->nama_kategori ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-3 py-1 rounded bg-gray-100">
                                    {{ $p->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-gray-500">
                                Tidak ada pengaduan.
                            </td>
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
