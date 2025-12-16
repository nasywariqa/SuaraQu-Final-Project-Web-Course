@extends('layouts.masyarakat')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-2xl font-bold mb-6">
        Dashboard Masyarakat
    </h1>

    <div class="grid grid-cols-4 gap-4">
        <div class="bg-white p-6 rounded shadow">
            Belum Divalidasi
        </div>
        <div class="bg-white p-6 rounded shadow">
            Sudah Divalidasi
        </div>
        <div class="bg-white p-6 rounded shadow">
            Sedang Diproses
        </div>
        <div class="bg-white p-6 rounded shadow">
            Selesai
        </div>
    </div>
@endsection
