@extends('layouts.admin')

@section('title', 'Edit Role User')

@section('content')
<div class="pb-4 mb-6 border-b border-black">
    <h1 class="text-2xl font-bold">
        <span class="text-[#4e6a30]">Edit Role User</span>
    </h1>
</div>

@if (session('warning'))
    <div class="mb-4 p-4 bg-yellow-100 text-yellow-700 rounded">
        {{ session('warning') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
        <ul class="list-disc pl-5 text-sm space-y-1">
            @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
@endif

<div class="bg-white rounded-lg shadow p-6 max-w-xl">
    <div class="mb-4">
        <p class="text-sm text-gray-600">Nama</p>
        <p class="font-semibold">{{ $user->name }}</p>
    </div>

    <div class="mb-6">
        <p class="text-sm text-gray-600">Email</p>
        <p class="font-semibold">{{ $user->email }}</p>
    </div>

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
        @csrf
        @method('PATCH')

        <div>
            <label class="block text-sm font-medium mb-1">Role</label>
            <select name="role" class="w-full border rounded px-3 py-2" required>
                @foreach($roles as $role)
                    <option value="{{ $role }}" @selected(old('role', $user->role) === $role)>
                        {{ $role }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-2">
            <button class="px-4 py-2 rounded bg-gradient-to-r from-[#4e6a30] to-[#bcec87] text-white font-semibold">
                Simpan
            </button>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded bg-gray-100 hover:bg-gray-200">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
