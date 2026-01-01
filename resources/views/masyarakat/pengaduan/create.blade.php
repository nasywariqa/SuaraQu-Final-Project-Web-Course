@extends('layouts.masyarakat')

@section('title', 'Buat Pengaduan')

@section('content')
<div class="max-w-3xl mx-auto mt-2 p-6 bg-white rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Buat Pengaduan</h2>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <p class="font-semibold mb-2">Ada error di input kamu:</p>
            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('masyarakat.pengaduan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        {{-- KATEGORI --}}
        <div>
            <label for="kategori_id" class="block text-gray-700 font-medium mb-1">Kategori</label>
            <select id="kategori_id" name="kategori_id"
                class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-green-200" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" @selected(old('kategori_id') == $kategori->id)>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('kategori_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        {{-- JUDUL --}}
        <div>
            <label for="judul" class="block text-gray-700 font-medium mb-1">Judul Pengaduan</label>
            <input type="text" id="judul" name="judul" value="{{ old('judul') }}"
                class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-green-200" required>
            @error('judul') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        {{-- DESKRIPSI --}}
        <div>
            <label for="deskripsi" class="block text-gray-700 font-medium mb-1">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4"
                class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-green-200" required>{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        {{-- LOKASI --}}
        <div>
            <label for="lokasi" class="block text-gray-700 font-medium mb-1">Lokasi (Opsional)</label>
            <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi') }}"
                class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-green-200">
            @error('lokasi') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

            {{-- Optional: koordinat (kalau nanti kamu pakai Maps) --}}
            <div class="grid grid-cols-2 gap-3 mt-3">
                <div>
                    <label for="latitude" class="block text-gray-700 text-sm mb-1">Latitude (Opsional)</label>
                    <input type="text" id="latitude" name="latitude" value="{{ old('latitude') }}"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-green-200">
                    @error('latitude') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="longitude" class="block text-gray-700 text-sm mb-1">Longitude (Opsional)</label>
                    <input type="text" id="longitude" name="longitude" value="{{ old('longitude') }}"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-green-200">
                    @error('longitude') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        {{-- LAMPIRAN MULTI --}}
        <div>
            <label for="lampiran" class="block text-gray-700 font-medium mb-1">Lampiran Foto (Opsional, bisa lebih dari 1)</label>
            <input type="file" id="lampiran" name="lampiran[]" multiple accept="image/*"
                class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-green-200">
            @error('lampiran') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            @error('lampiran.*') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

            <p class="text-xs text-gray-500 mt-1">Format: JPG/PNG/WEBP, maks 4MB per file.</p>
        </div>

        <button type="submit"
            class="bg-green-600 text-white font-semibold px-6 py-2 rounded-md hover:bg-green-700 transition">
            Kirim Pengaduan
        </button>
    </form>
</div>
@endsection

{{-- @extends('masyarakat.dashboard')
@section('title', 'Buat Pengaduan')
@section('content')
<div class="max-w-3xl mx-auto mt-2 p-6 bg-white rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Buat Pengaduan</h2>

    <form action="{{ route('masyarakat.pengaduan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div>
            <label for="kategori_id" class="block text-gray-700 font-medium mb-1">Kategori</label>
            <select id="kategori_id" name="kategori_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-green-200" required>
                <option value="">-- Pilih Kategori --</option>
                {{-- @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                @endforeach --}}
            {{-- </select>
            @error('kategori_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="judul" class="block text-gray-700 font-medium mb-1">Judul Pengaduan</label>
            <input type="text" id="judul" name="judul" class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-green-200" required>
            @error('judul') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="deskripsi" class="block text-gray-700 font-medium mb-1">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-green-200" required></textarea>
            @error('deskripsi') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="lokasi" class="block text-gray-700 font-medium mb-1">Lokasi</label>
            <input type="text" id="lokasi" name="lokasi" class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-green-200">
            @error('lokasi') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="foto" class="block text-gray-700 font-medium mb-1">Lampiran Foto (Opsional)</label>
            <input type="file" id="foto" name="foto" accept="image/*" class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-green-200">
            @error('foto') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="bg-green-600 text-white font-semibold px-6 py-2 rounded-md hover:bg-green-700 transition">Kirim Pengaduan</button>
    </form>
</div> --}}
{{-- @endsection --}}
