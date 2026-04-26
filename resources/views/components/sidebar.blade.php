<aside class="hidden lg:flex flex-col w-64 gap-2 sticky top-24 h-[calc(100vh-120px)]">

    <a href="{{ route('dashboard') }}"
        class="sidebar-item p-4 rounded-2xl flex items-center gap-3
    {{ request()->routeIs('dashboard') ? 'font-bold bg-pink-100 text-pink-500' : 'font-semibold text-gray-500' }}">
        Beranda
    </a>

    <a href="{{ route('pengelolaan') }}"
        class="sidebar-item p-4 rounded-2xl flex items-center gap-3
    {{ request()->routeIs('pengelolaan') ? 'font-bold bg-pink-100 text-pink-500' : 'font-semibold text-gray-500' }}">
        Antrean Kiriman

        <span class="ml-auto bg-pink-500 text-white text-[10px] px-2 py-0.5 rounded-full">
            12
        </span>
    </a>
    <div class="mt-auto mb-6 p-5 bg-white/50 rounded-[30px] border border-white">
        <p class="text-xs font-bold text-pink-400 uppercase tracking-widest mb-3">
            Bulan Ini
        </p>

        <div class="space-y-3">
            <div>
                <div class="flex justify-between text-xs mb-1">
                    <span class="font-semibold text-gray-500">Total Confess</span>
                    <span class="text-pink-500">+20%</span>
                </div>

                <div class="w-full bg-gray-200 h-1.5 rounded-full">
                    <div class="bg-pink-400 h-1.5 rounded-full" style="width: 75%"></div>
                </div>
            </div>

            <p class="text-[11px] text-gray-400">
                35 kiriman baru diverifikasi minggu ini.
            </p>
        </div>
    </div>

</aside>
