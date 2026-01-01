{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}
@extends('layouts.masyarakat')

@section('title', 'Edit Profile')

@section('content')
<div class="max-w-4xl mx-auto p-6">

    <h1 class="text-2xl font-semibold mb-6">
        Edit Profil
    </h1>

    {{-- ALERT --}}
    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if (session('warning'))
        <div class="mb-4 p-4 bg-yellow-100 text-yellow-700 rounded">
            {{ session('warning') }}
        </div>
    @endif

    <form method="POST"
          action="{{ route('profile.update') }}"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf
        @method('PATCH')

        {{-- ================= USER ================= --}}
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-lg font-medium mb-4">Data Akun</h2>

            <div class="mb-4">
                <label class="block text-sm mb-1">Nama</label>
                <input type="text"
                       name="name"
                       value="{{ old('name', auth()->user()->name) }}"
                       class="w-full border rounded px-3 py-2">
                @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">Email</label>
                <input type="email"
                       name="email"
                       value="{{ old('email', auth()->user()->email) }}"
                       class="w-full border rounded px-3 py-2">
                @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- ================= PROFILE ================= --}}
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-lg font-medium mb-4">Data Pribadi</h2>

            {{-- NIK --}}
            <div class="mb-4">
                <label class="block text-sm mb-1">NIK</label>
                <input type="text"
                       name="nik"
                       value="{{ old('nik', auth()->user()->profile->nik ?? '') }}"
                       class="w-full border rounded px-3 py-2">
                @error('nik') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            {{-- NO HP --}}
            <div class="mb-4">
                <label class="block text-sm mb-1">No HP</label>
                <input type="text"
                       name="no_hp"
                       value="{{ old('no_hp', auth()->user()->profile->no_hp ?? '') }}"
                       class="w-full border rounded px-3 py-2">
                @error('no_hp') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            {{-- ALAMAT --}}
            <div class="mb-4">
                <label class="block text-sm mb-1">Alamat</label>
                <textarea name="alamat"
                          rows="3"
                          class="w-full border rounded px-3 py-2">{{ old('alamat', auth()->user()->profile->alamat ?? '') }}</textarea>
                @error('alamat') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            {{-- FOTO KTP --}}
            <div>
                <label class="block text-sm mb-1">Foto KTP</label>

                @if (auth()->user()->profile?->foto_ktp)
                    <img src="{{ asset('storage/' . auth()->user()->profile->foto_ktp) }}"
                         class="w-40 mb-2 rounded border">
                @endif

                <input type="file"
                       name="foto_ktp"
                       class="w-full border rounded px-3 py-2">
                @error('foto_ktp') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- SUBMIT --}}
        <div class="flex justify-end">
            <button type="submit"
                    class="px-6 py-2 bg-gradient-to-r from-[#4e6a30] to-[#bcec87] text-white rounded hover:bg-blue-700">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>
@endsection
