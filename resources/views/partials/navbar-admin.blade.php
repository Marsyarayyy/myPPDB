<header class="fixed top-0 left-[301px] right-0 h-[95px] bg-white border-b border-[#D9D9D9] flex items-center px-6 z-20">
    <div class="flex-1">
        <h1 class="text-[25px] font-bold">Selamat Datang!</h1>
    </div>

    <div class="flex items-center gap-4">
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit"
                class="px-3 py-2 rounded bg-gray-100 text-gray-700 hover:bg-gray-200">
                Logout
            </button>
        </form>
    </div>
</header>
