@extends('layouts.admin')

@section('title', 'Manajemen Users')

@section('content')
<div class="pb-4 mb-6 border-b border-black flex items-center justify-between">
    <h1 class="text-2xl font-bold">
        <span class="text-[#4e6a30]">Manajemen Users</span>
    </h1>
</div>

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

<div class="bg-white rounded-lg shadow p-4 mb-4">
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col md:flex-row gap-3">
        <input
            type="text"
            name="q"
            value="{{ $q }}"
            placeholder="Cari nama/email/role..."
            class="w-full md:w-96 border rounded px-3 py-2"
        />
        <div class="flex gap-2">
            <button class="px-4 py-2 rounded bg-gradient-to-r from-[#4e6a30] to-[#bcec87] text-white font-semibold">
                Cari
            </button>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded bg-gray-100 hover:bg-gray-200">
                Reset
            </a>
        </div>
    </form>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="p-4 border-b">
        <p class="text-sm text-gray-600">
            Total: {{ $users->total() }} user
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold">Nama</th>
                    <th class="text-left px-4 py-3 font-semibold">Email</th>
                    <th class="text-left px-4 py-3 font-semibold">Role</th>
                    <th class="text-left px-4 py-3 font-semibold w-40">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr class="border-t">
                        <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded text-xs bg-gray-100">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.users.edit', $user) }}"
                               class="px-3 py-1 rounded bg-gray-100 hover:bg-gray-200">
                                Edit Role
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-500">
                            Tidak ada user.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 border-t">
        {{ $users->links() }}
    </div>
</div>
@endsection
