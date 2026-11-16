<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div x-data="posApp({{ Js::from($menus) }})" class="flex h-screen w-full overflow-hidden">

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
            <form method="POST" action="#">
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

    <main class="ml-[230px] flex min-h-screen min-w-0 flex-1 flex-col">
        <header class="flex h-[72px] items-center justify-between border-b border-[#DEBBA5]/60 bg-white/60 px-6 sm:px-8">
                <h1 class="text-lg font-bold">Kelola Menu</h1>
        </header>

        <section class="mb-4 space-y-3">
            <div class="mx-w-sm">
                <label for="pencarianMenu" class="mb-1.5 block text-[10px] font-semibold">Cari Menu</label>
                <div class="relative">
                    <input type="text" id="pencarianMenu" placeholder="Cari Menu..." class="w-full rounded-lg border border-[#DEBBA5] bg-white py-2.5 pl-9 pr-3 text-[10px} outline-none transition placeholder:text-[#6E402E]/40 focus:border-[#6E402E]">
                </div>

                <button type="button" onclick="" class="inline-flex items-center justify-center gap-2 self-start rounded-lg bg-[#6E402E] px-4 py-2.5 text-[10px] font-semibold text-white shadow-sm transition hover:bg-[#593323] sm:self-auto">
                    + Tambah Menu
                </button>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <label for="filterKategori" class="text-[10px] font-semibold">Kategori</label>
                <select id="filterKategori" class="min-w-[125px] rounded-lg border border-[#DEBBA5] bg-white px-3 py-2 text-[10px] outline-none focus:border-[#6E402E]">
                    <option value="semua">Semua Kategori</option>
                    <option value="kopi">Kopi</option>
                    <option value="nonkopi">Non Kopi</option>
                    <option value="makanan">Makanan</option>
                </select>

                <label for="filterKategori" class="text-[10px] font-semibold">Status</label>
                <select id="filterKategori" class="min-w-[125px] rounded-lg border border-[#DEBBA5] bg-white px-3 py-2 text-[10px] outline-none focus:border-[#6E402E]">
                    <option value="semua">Semua Status</option>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>
        </section>

        <section class="overflow-hidden rounded-xl border border-[#DEBBA5]/80 bg-white/80">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[800px] text-left">
                    <thead class="bg-[#6E402E]/10">
                        <tr class="text-[10px] font-bold text-[#6E402E]">
                            <th class="px-4 py-3">Nama Menu</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Harga Jual</th>
                            <th class="px-4 py-3">status</th>
                            <th class="px-4 py-3">Resep</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabelMenu" class="divide-y divide-[#DEBBA5]/50 text-[10px]">

                    </tbody>
                </table>

                <div id="emptyState" class="hidden px-4 py-12 text-center">
                    
                </div>
            </div>
        </section>
    </main>

    </div>
</body>
</html>
