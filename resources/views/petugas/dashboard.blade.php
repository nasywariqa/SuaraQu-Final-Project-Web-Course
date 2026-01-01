@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')

@section('content')
<div class="pb-4 mb-6 border-b border-black">
    <h1 class="text-2xl font-bold">
        <span class="text-[#4e6a30]">Dashboard Petugas</span>
    </h1>
</div>

@if (session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
@endif
@if (session('warning'))
    <div class="mb-4 p-4 bg-yellow-100 text-yellow-700 rounded">{{ session('warning') }}</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <a href="{{ route('petugas.pengaduan.index', ['status' => 'belum_divalidasi']) }}"
       class="bg-white rounded-2xl shadow-md p-6 text-center hover:bg-gray-50">
        <p class="text-[#4e6a30] text-lg font-semibold mb-4">Belum<br>Divalidasi</p>
        <p class="text-[#4e6a30] text-5xl font-bold">{{ $counts->belum_divalidasi ?? 0 }}</p>
    </a>

    <a href="{{ route('petugas.pengaduan.index', ['status' => 'sudah_divalidasi']) }}"
       class="bg-white rounded-2xl shadow-md p-6 text-center hover:bg-gray-50">
        <p class="text-[#4e6a30] text-lg font-semibold mb-4">Sudah<br>Divalidasi</p>
        <p class="text-[#4e6a30] text-5xl font-bold">{{ $counts->sudah_divalidasi ?? 0 }}</p>
    </a>

    <a href="{{ route('petugas.pengaduan.index', ['status' => 'diproses']) }}"
       class="bg-white rounded-2xl shadow-md p-6 text-center hover:bg-gray-50">
        <p class="text-[#4e6a30] text-lg font-semibold mb-4">Sedang<br>Diproses</p>
        <p class="text-[#4e6a30] text-5xl font-bold">{{ $counts->diproses ?? 0 }}</p>
    </a>

    <a href="{{ route('petugas.pengaduan.index', ['status' => 'selesai']) }}"
       class="bg-white rounded-2xl shadow-md p-6 text-center hover:bg-gray-50">
        <p class="text-[#4e6a30] text-lg font-semibold mb-4">Sudah<br>Selesai</p>
        <p class="text-[#4e6a30] text-5xl font-bold">{{ $counts->selesai ?? 0 }}</p>
    </a>
</div>
@endsection
