<form method="POST" action="{{ route('logout') }}">
    @csrf

    <button type="submit"
        class="w-full text-left font-semibold px-4 py-2 rounded hover:bg-white">
        Logout
    </button>
    
</form>
