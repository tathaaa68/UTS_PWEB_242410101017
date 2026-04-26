<nav class="fixed top-0 w-full z-50 glass-nav border-b border-white/40 px-6 py-4 flex justify-between items-center">

    <div class="flex items-center gap-2">
        <div class="w-10 h-10 bg-pink-200 rounded-full border-2 border-white overflow-hidden cursor-pointer">
            <img src="{{ asset('logofix.jpg') }}" alt="Logo Confess">
        </div>
        <span class="text-xl font-bold tracking-tight text-gray-800">
            Confess.in
            <span class="text-xs bg-gray-200 px-2 py-0.5 rounded ml-1 font-medium text-gray-500">
                {{ session('username') }}
            </span>
        </span>
    </div>

    <div class="flex items-center gap-4">
        <div class="relative hidden md:block">
            <input type="text" placeholder="Cari curhatan..."
                class="bg-white/50 border border-pink-100 rounded-full px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-200 w-64">
        </div>

        <a href="{{ route('profile') }}"
            class="w-10 h-10 bg-pink-200 rounded-full border-2 border-white overflow-hidden cursor-pointer">
            <img src="logouser.jpg?seed={{ session('username') }}" alt="Admin Avatar">
        </a>
    </div>

</nav>
