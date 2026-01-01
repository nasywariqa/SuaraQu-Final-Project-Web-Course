<aside class="w-64 text-white flex flex-col" style="background-color: #bcec87;">

    {{-- USER INFO --}}
    <div class="p-6 border-b font-semibold text-[#4e6a30] border-[#4e6a30]">
        <div class="font-semibold text-lg">
            {{ auth()->user()->name }}
        </div>
        <div class="text-sm opacity-80">
            User
        </div>
    </div>

    {{-- MENU --}}
    <nav class="flex-1 p-4 space-y-2 font-semibold text-[#4e6a30]">
        <a href="{{ route('masyarakat.dashboard') }}" class="block px-4 py-2 rounded hover:bg-white">
            Dashboard
        </a>

        <a href="{{ route('masyarakat.riwayat') }}" class="block px-4 py-2 rounded hover:bg-white">
            Riwayat
        </a>

        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 rounded hover:bg-white">
            Profile
        </a>
    </nav>

    {{-- LOGOUT --}}
    <div class="p-4 border-t text-[#4e6a30] border-[#4e6a30] ">
        @include('components.common.logout-button')
    </div>

</aside>
