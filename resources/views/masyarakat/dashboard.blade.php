@extends('layouts.masyarakat')

@section('title', 'Dashboard')

@section('content')

    {{-- Header --}}
    <div class="pb-4 mb-6 border-b border-black">
        <h1 class="text-2xl font-bold">
            <span class="text-[#4e6a30]">
                Dashboard Masyarakat
            </span>
        </h1>
    </div>

    <div class="grid grid-cols-1 gap-4 pb-6">
        <a href="{{ route('masyarakat.pengaduan.create') }}"
            class="group bg-gradient-to-r from-[#4e6a30] to-[#bcec87]
                  p-6 shadow
                  flex flex-col items-center justify-center text-center
                  h-40 rounded-3xl
                  transition-all duration-300 hover:scale-100">

            <span class="text-white text-5xl font-bold leading-none
                         transition-colors duration-300">
                +
            </span>

            <span class="text-white mt-2 text-lg font-semibold
                         transition-colors duration-300">
                Buat Aduan
            </span>
        </a>
    </div>

    {{-- Card Status --}}
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-6">

    {{-- Belum Divalidasi --}}
    <a href="{{ route('masyarakat.riwayat', ['status' => 'belum_divalidasi']) }}"
       class="bg-white rounded-2xl shadow-md p-6 text-center hover:bg-gray-50 transition">
        <p class="text-[#4e6a30] text-lg font-semibold mb-4">
            Belum<br>Divalidasi
        </p>
        <p class="text-[#4e6a30] text-5xl font-bold">
            {{ $counts->belum_divalidasi ?? 0 }}
        </p>
    </a>

    {{-- Sudah Divalidasi --}}
    <a href="{{ route('masyarakat.riwayat', ['status' => 'sudah_divalidasi']) }}"
       class="bg-white rounded-2xl shadow-md p-6 text-center hover:bg-gray-50 transition">
        <p class="text-[#4e6a30] text-lg font-semibold mb-4">
            Sudah<br>Divalidasi
        </p>
        <p class="text-[#4e6a30] text-5xl font-bold">
            {{ $counts->sudah_divalidasi ?? 0 }}
        </p>
    </a>

    {{-- Sedang Diproses --}}
    <a href="{{ route('masyarakat.riwayat', ['status' => 'diproses']) }}"
       class="bg-white rounded-2xl shadow-md p-6 text-center hover:bg-gray-50 transition">
        <p class="text-[#4e6a30] text-lg font-semibold mb-4">
            Sedang<br>Diproses
        </p>
        <p class="text-[#4e6a30] text-5xl font-bold">
            {{ $counts->diproses ?? 0 }}
        </p>
    </a>

    {{-- Sudah Selesai --}}
    <a href="{{ route('masyarakat.riwayat', ['status' => 'selesai']) }}"
       class="bg-white rounded-2xl shadow-md p-6 text-center hover:bg-gray-50 transition">
        <p class="text-[#4e6a30] text-lg font-semibold mb-4">
            Sudah<br>Selesai
        </p>
        <p class="text-[#4e6a30] text-5xl font-bold">
            {{ $counts->selesai ?? 0 }}
        </p>
    </a>

</div>


@endsection
