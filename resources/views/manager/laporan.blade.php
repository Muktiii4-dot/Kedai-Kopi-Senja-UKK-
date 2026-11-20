<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Manager | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="flex h-screen w-full overflow-hidden">

    <x-sidebar-manager />

    <main class="flex min-h-screen min-w-0 flex-1 flex-col px-7 py-6 lg:px-9">
        <header class="mb-6 flex flex-col justify-between gap-4 xl:flex-row xl:items-center">
            <div>
                <h1 class="text-xl font-bold tracking-tight">Laporan</h1>
            </div>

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