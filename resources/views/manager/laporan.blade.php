<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Manager | Kedai Kopi Senja</title>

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

    <main class="ml-[230px] flex min-h-screen min-w-0 flex-1 flex-col p-5 sm:p-7 lg:p-8">
        <header class="mb-6 flex flex-col justify-between gap-4 xl:flex-row xl:items-center">
            <h1 class="text-xl font-bold tracking-tight text-[#6E402E]">Laporan</h1>

            <div class="flex flex-wrap items-center gap-2">
                <div class="flex items-center gap-1.5 rounded-lg border border-[#DEBBA5]/80 bg-white/70 p-1">
                    <button type="button" data-period="hari" class="period-button rounded-md bg-[#6E402E] px-3 py-2 text-[10px] font-semibold text-white transition">
                        Hari Ini
                    </button>

                    <button type="button" data-period="minggu" class="period-button rounded-md bg-[#6E402E] px-3 py-2 text-[10px] font-semibold text-white transition">
                        Minggu Ini
                    </button>

                    <button type="button" data-period="bulan" class="period-button rounded-md bg-[#6E402E] px-3 py-2 text-[10px] font-semibold text-white transition">
                        Bulan Ini
                    </button>
                </div>
            </div>
        </header>

        <section class="mb-5 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-medium text-[#6E402E]/60">Total Pendapatan</p>
                </div>
            </div>

            <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-medium text-[#6E402E]/60">Total Pesanan</p>
                </div>
            </div>

            <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-medium text-[#6E402E]/60">Rata-Rata Nilai Pesanan</p>
                </div>
            </div>

            <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-medium text-[#6E402E]/60">Menu Terlaris</p>
                </div>
            </div>
        </section>

        <section class="mb-5 grid grid-cols-1 gap-4 xl:grid-cols-5">
            <div class="overflow-hidden rounded-xl border border-[#DEBBA5]/80 bg-white/75 xl:col-span-3">
                <div class="flex items-center justify-between border-b border-[#DEBBA5]/60 px-4 py-3">
                    <div>
                        <h2 class="text-xs font-bold">Rincian Pendapatan Harian</h2>
                    </div>
                    <span class="text-[9px] text-[#6E402E]/50">5 HAri Terakhir</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[530px] text-left">
                        <thead class="bg-[#DEBBA5]/20">
                            <tr class="text-[9px] font-semibold text-[#6E402E]/70">
                                <th class="px-4 py-2.5">Tanggal</th>
                                <th class="px-3 py-2.5 text-center">Pesanan</th>
                                <th class="px-3 py-2.5 text-right">Rata-Rata</th>
                                <th class="px-4 py-2.5 text-right">Pendapatan</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#DEBBA5]/35 text-[10px]">

                        </tbody>

                        <tfoot class="border-t border-[#DEBBA5]/70 bg-[#DEBBA5]/20">
                            <tr class="text-[10px] font-bold">
                                <td class="px-4 py-3">Total</td>
                                <td class="px-3 py-3 text-center"></td>
                                <td class="px-3 py-3 text-right"></td>
                                <td class="px-4 py-3 text-right"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 xl:col-span-2">
                <div class="flex items-center justify-between border-b border-[#DEBBA5]/60 px-4 py-3">
                    <div>
                        <h2 class="text-xs font-bold">Pesanan Online dan Offline</h2>
                    </div>
                </div>

                <div class="space-y-5 p-4">
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <span class="text-[10px] font-semibold">Online</span>
                        </div>

                        <br>
                        <br>

                        <div class="mb-2 flex items-center justify-between">
                            <span class="text-[10px] font-semibold">Offline</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 gap-4 xl:grid-cols-5">
            <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 xl:col-span-3">
                <div class="flex items-center justify-between border-b border-[#DEBBA5]/60 px-4 py-3">
                    <div>
                        <h2 class="text-xs font-bold">Menu Terlaris</h2>
                    </div>
                    <a href="#" class="text-[9px] font-medium text-[#6E402E]/65 transition hover:text-[#6E402E]">
                        Lihat Semua
                    </a>
                </div>

                <div class="space-y-4 p-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#DEBBA5]/50 text-[10px] font-bold">
                            1
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#DEBBA5]/50 text-[10px] font-bold">
                            2
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#DEBBA5]/50 text-[10px] font-bold">
                            3
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#DEBBA5]/50 text-[10px] font-bold">
                            4
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#DEBBA5]/50 text-[10px] font-bold">
                            5
                        </span>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-xl border border-[#DEBBA5]/80 bg-white/75 xl:col-span-2">
                <div class="flex items-center justify-between border-b border-[#DEBBA5]/60 px-4 py-3">
                    <div>
                        <h2 class="text-xs font-bold">Stok Bahan Menipis</h2>
                    </div>
                    <a href="#" class="text-[9px] font-medium text-[#6E402E]/65 transition hover:text-[#6E402E]">
                        Kelola Bahan
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[430px] text-left">
                        <thead class="bg-[#DEBBA5]/20">
                            <tr class="text-[9px] font-semibold text-[#6E402E]/70">
                                <th class="px-3 py-2.5">Bahan</th>
                                <th class="px-3 py-2.5">Sisa</th>
                                <th class="px-3 py-2.5">Minimum</th>
                                <th class="px-3 py-2.5 text-center">Status</th>
                            </tr>
                        </thead>

                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

    </div>
</body>
</html>