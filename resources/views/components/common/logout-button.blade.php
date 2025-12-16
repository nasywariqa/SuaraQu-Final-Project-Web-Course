<form method="POST" action="{{ route('logout') }}">
    @csrf

    <button type="submit"
        class="w-full text-left px-4 py-2 rounded hover:bg-[#b8e986]">
        Logout
    </button>
    
</form>
