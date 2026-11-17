<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="flex h-screen w-full overflow-hidden">

    <aside class="w-64 shrink-0 bg-[#F3E9E1] border-r border-wood/70 rounded-r-2xl flex flex-col justify-between z-10">
        <div>
            <div class="p-5 border-b border-wood/60 flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-wood/50 border border-earthy/20 flex items-center justify-center shrink-0">
                    <img src="" alt="">
                </div>
                <span class="font-semibold text-base tracking-tight text-earthy">Kedai Kopi Senja</span>
            </div>

            <nav class="p-3 space-y-1.5 mt-1">
                <a href="{{ route('manager.laporan') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg bg-earthy text-ivory font-medium text-sm shadow-xs">
                    <span>Laporan</span>
                </a>

                <a href="{{ route('manager.kelola-bahan') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-earthy/80 hover:bg-wood/40 hover:text-earthy font-medium text-sm transition">
                    <span>Kelola Bahan</span>
                </a>

                <a href="{{ route('manager.kelola-menu') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-earthy/80 hover:bg-wood/40 hover:text-earthy font-medium text-sm transition">
                    <span>Kelola Menu</span>
                </a>

                <a href="{{ route('manager.kelola-resep') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-earthy/80 hover:bg-wood/40 hover:text-earthy font-medium text-sm transition">
                    <span>Kelola Resep</span>
                </a>
                <a href="{{ route('manager.pengaturan') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-earthy/80 hover:bg-wood/40 hover:text-earthy font-medium text-sm transition">
                    <span>Pengaturan</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-wood/60 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-full bg-ivory border border-wood flex items-center justify-center shrink-0 text-xs font-bold text-earthy">
                    {{ substr(auth()->user()->name ?? 'M', 0, 1) }}
                </div>
                <div class="truncate">
                    <p class="text-xs font-semibold text-earthy truncate">{{ auth()->user()->name ?? 'Nama Manager' }}</p>
                    <p class="text-[11px] text-earthy/65 truncate">{{ auth()->user()->email ?? 'manager@email.com' }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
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

    <main class="flex min-h-screen min-w-0 flex-1 flex-col px-7 py-6 lg:px-9">
        <header class="mb-5">
            <div>
                <h1 class="text-xl font-bold tracking-tight">Kelola Bahan</h1>
            </div>
        </header>

        <section class="min-h-[500px] rounded-xl border border-[#DEBBA5]/80 bg-white p-5 sm:p-6">
            <div class="mb-5">
                <h2 class="text-sm font-bold text-[#6E402E]">Ubah Password</h2>
            </div>

            <form>
                <div class="mb-4">
                    <label for="passwordSekarang" class="mb-1.5 block text-[10px] font-semibold text-[#6E402E]">Password Sekarang</label>

                    <div class="flex overflow-hidden rounded-lg border border-[#DEBBA5] bg-white focus-within:border-[#6E402E]">
                        <input type="password" id="passwordSekarang" placeholder="Masukkan password Sekarang"
                        class="min-w-0 flex-1 px-3 py-2.5 text-[10px] text-[#6E402E] outline-none placeholder:text-[#8B7770]/60">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="passwordBaru" class="mb-1.5 block text-[10px] font-semibold text-[#6E402E]">
                        Password baru
                    </label>

                    <div class="flex overflow-hidden rounded-lg border border-[#DEBBA5] bg-white focus-within:border-[#6E402E]">
                        <input type="password" id="passwordBaru" placeholder="Masukkan password baru"
                            class="min-w-0 flex-1 px-3 py-2.5 text-[10px] text-[#6E402E] outline-none placeholder:text-[#8B7770]/60">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="konfirmasiPassword" class="mb-1.5 block text-[10px] font-semibold text-[#6E402E]">
                        Konfirmasi password baru
                    </label>

                    <div class="flex overflow-hidden rounded-lg border border-[#DEBBA5] bg-white focus-within:border-[#6E402E]">
                        <input type="password" id="konfirmasiPassword" placeholder="Ulangi password baru"
                        class="min-w-0 flex-1 px-3 py-2.5 text-[10px] text-[#6E402E] outline-none placeholder:text-[#8B7770]/60">
                    </div>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="reset"
                    class="rounded-lg border border-[#DEBBA5] bg-[#F3E9E1] px-4 py-2.5 text-[10px] font-semibold text-[#6E402E] transition hover:bg-[#DEBBA5]/60">
                        Batal
                    </button>

                    <button type="button"
                    class="rounded-lg bg-[#6E402E] px-4 py-2.5 text-[10px] font-semibold text-white transition hover:bg-[#593323]">
                        Simpan Password
                    </button>
                </div>
            </form>
        </section>
    </main>

    </div>
</body>
</html>