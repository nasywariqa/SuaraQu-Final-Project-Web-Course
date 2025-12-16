<aside class="w-64 text-white flex flex-col" style="background-color: #5c7a2d;">

    {{-- USER INFO --}}
    <div class="p-6 border-b border-white-500">
        <div class="font-semibold text-lg">
            {{ auth()->user()->name }}
        </div>
        <div class="text-sm opacity-80">
            Masyarakat
        </div>
    </div>

    {{-- MENU --}}
    <nav class="flex-1 p-4 space-y-2">
        <a href="{{ route('masyarakat.dashboard') }}" class="block px-4 py-2 rounded hover:bg-[#b8e986]">
            Dashboard
        </a>

        <a href="{{ route('masyarakat.riwayat') }}" class="block px-4 py-2 rounded hover:bg-[#b8e986]">
            Riwayat
        </a>

        <a href="{{ route('masyarakat.pengaduan.create') }}" class="block px-4 py-2 rounded hover:bg-[#b8e986]">
            Buat Aduan
        </a>

        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 rounded hover:bg-[#b8e986]">
            Profile
        </a>
    </nav>

    {{-- LOGOUT --}}
    <div class="p-4 border-t border-white-500">
        @include('components.common.logout-button')
    </div>

</aside>
