<aside class="w-64 h-full shrink-0 bg-[#F3E9E1] border-r border-wood/70 rounded-r-2xl flex flex-col justify-between z-10">
    <div>
        <div class="p-5 border-b border-wood/60 flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-wood/50 border border-earthy/20 flex items-center justify-center shrink-0">
                <img src="" alt="">
            </div>

            <span class="font-semibold text-base tracking-tight text-earthy">
                Kedai Kopi Senja
            </span>
        </div>

        <nav class="p-3 space-y-1.5 mt-1">
            <a href="{{ route('kasir.input-pesanan') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-sm transition-all duration-200
                {{ request()->routeIs('kasir.input-pesanan*', 'kasir.simpan-pesanan')
                    ? 'bg-[#6E402E] text-white shadow-md border border-[#593323]'
                    : 'text-[#6E402E] hover:bg-[#DEBBA5]/50 hover:text-[#593323]' }}">
                <span>Input Pesanan</span>
            </a>

            <a href="{{ route('kasir.list-pesanan') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-sm transition-all duration-200
                {{ request()->routeIs('kasir.list-pesanan*')
                    ? 'bg-[#6E402E] text-white shadow-md border border-[#593323]'
                    : 'text-[#6E402E] hover:bg-[#DEBBA5]/50 hover:text-[#593323]' }}">
                <span>List Pesanan</span>
            </a>

            <a href="{{ route('kasir.reset-password') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-sm transition-all duration-200
                {{ request()->routeIs('kasir.reset-password*')
                    ? 'bg-[#6E402E] text-white shadow-md border border-[#593323]'
                    : 'text-[#6E402E] hover:bg-[#DEBBA5]/50 hover:text-[#593323]' }}">
                <span>Reset Password Pelanggan</span>
            </a>

            <a href="{{ route('kasir.pengaturan') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-sm transition-all duration-200
                {{ request()->routeIs('kasir.pengaturan*')
                    ? 'bg-[#6E402E] text-white shadow-md border border-[#593323]'
                    : 'text-[#6E402E] hover:bg-[#DEBBA5]/50 hover:text-[#593323]' }}">
                <span>Ubah Password</span>
            </a>
        </nav>
    </div>

    <div class="p-4 border-t border-wood/60 flex items-center justify-between gap-2">
        <div class="flex items-center gap-2.5 min-w-0">
            <div class="w-9 h-9 rounded-full bg-ivory border border-wood flex items-center justify-center shrink-0 text-xs font-bold text-earthy">
                {{ substr(auth()->user()->name ?? 'NK', 0, 2) }}
            </div>
            <div class="truncate">
                <p class="text-xs font-semibold text-earthy truncate">{{ auth()->user()->name ?? 'Nama Kasir' }}</p>
                <p class="text-[11px] text-earthy/65 truncate">{{ auth()->user()->email ?? 'kasir@email.com' }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('kasir.logout') }}">
            @csrf
            <button type="submit" title="Keluar"
                    class="p-2 rounded-lg bg-ivory border border-wood hover:bg-wood/40 text-earthy transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
            </button>
        </form>
    </div>

</aside>