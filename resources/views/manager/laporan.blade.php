<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Manager | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F3ED] text-[#6E402E]">

<div class="flex h-screen w-full overflow-hidden">

    <x-sidebar-manager />

    <main class="flex min-h-screen min-w-0 flex-1 flex-col overflow-y-auto px-5 py-6 lg:px-9">

        {{-- Header --}}
        <header class="mb-6 flex flex-col justify-between gap-4 xl:flex-row xl:items-center">
            <div>
                <h1 class="text-xl font-bold tracking-tight">Laporan</h1>
                <p class="mt-1 text-xs text-[#6E402E]/60">
                    Ringkasan performa dan aktivitas Kedai Kopi Senja.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <div class="flex items-center gap-1.5 rounded-lg border border-[#DEBBA5]/80 bg-white/70 p-1">
                    @foreach ([
                        'hari' => 'Hari Ini',
                        'minggu' => 'Minggu Ini',
                        'bulan' => 'Bulan Ini',
                    ] as $key => $label)
                        <a
                            href="{{ route('manager.laporan', ['periode' => $key]) }}"
                            class="rounded-md px-3 py-2 text-[10px] font-semibold transition
                                {{ $period === $key
                                    ? 'bg-[#6E402E] text-white'
                                    : 'text-[#6E402E]/65 hover:bg-[#DEBBA5]/30' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>
        </header>

        {{-- Summary Cards --}}
        <section class="mb-5 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">
                <p class="text-[10px] font-medium text-[#6E402E]/60">
                    Total Pendapatan
                </p>

                <p class="mt-3 text-xl font-bold tracking-tight">
                    Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
                </p>

                <p class="mt-1 text-[9px] text-[#6E402E]/50">
                    Dari pesanan selesai
                </p>
            </div>

            <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">
                <p class="text-[10px] font-medium text-[#6E402E]/60">
                    Total Pesanan
                </p>

                <p class="mt-3 text-xl font-bold tracking-tight">
                    {{ number_format($totalPesanan, 0, ',', '.') }}
                </p>

                <p class="mt-1 text-[9px] text-[#6E402E]/50">
                    Pesanan yang telah selesai
                </p>
            </div>

            <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">
                <p class="text-[10px] font-medium text-[#6E402E]/60">
                    Rata-Rata Nilai Pesanan
                </p>

                <p class="mt-3 text-xl font-bold tracking-tight">
                    Rp{{ number_format($rataRataPesanan, 0, ',', '.') }}
                </p>

                <p class="mt-1 text-[9px] text-[#6E402E]/50">
                    Rata-rata per pesanan selesai
                </p>
            </div>

            <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">
                <p class="text-[10px] font-medium text-[#6E402E]/60">
                    Menu Terlaris
                </p>

                <p class="mt-3 truncate text-lg font-bold tracking-tight">
                    {{ $menuTerlaris->first()?->nama_menu ?? 'Belum ada data' }}
                </p>

                <p class="mt-1 text-[9px] text-[#6E402E]/50">
                    @if ($menuTerlaris->isNotEmpty())
                        {{ number_format($menuTerlaris->first()->total_terjual, 0, ',', '.') }} terjual
                    @else
                        Belum ada penjualan selesai
                    @endif
                </p>
            </div>

        </section>

        {{-- Daily Revenue and Order Type --}}
        <section class="mb-5 grid grid-cols-1 gap-4 xl:grid-cols-5">

            {{-- Daily Revenue --}}
            <div class="overflow-hidden rounded-xl border border-[#DEBBA5]/80 bg-white/75 xl:col-span-3">

                <div class="flex items-center justify-between border-b border-[#DEBBA5]/60 px-4 py-3">
                    <div>
                        <h2 class="text-xs font-bold">
                            Rincian Pendapatan Harian
                        </h2>
                        <p class="mt-1 text-[9px] text-[#6E402E]/50">
                            Lima hari terakhir
                        </p>
                    </div>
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
                            @forelse ($rincianHarian as $daily)
                                <tr>
                                    <td class="px-4 py-3 font-medium">
                                        {{ $daily['tanggal'] }}
                                    </td>

                                    <td class="px-3 py-3 text-center">
                                        {{ number_format($daily['jumlah_pesanan'], 0, ',', '.') }}
                                    </td>

                                    <td class="px-3 py-3 text-right">
                                        Rp{{ number_format($daily['rata_rata'], 0, ',', '.') }}
                                    </td>

                                    <td class="px-4 py-3 text-right font-semibold">
                                        Rp{{ number_format($daily['pendapatan'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-[#6E402E]/50">
                                        Belum ada data pendapatan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        <tfoot class="border-t border-[#DEBBA5]/70 bg-[#DEBBA5]/20">
                            <tr class="text-[10px] font-bold">
                                <td class="px-4 py-3">Total</td>

                                <td class="px-3 py-3 text-center">
                                    {{ number_format($totalPesananHarian, 0, ',', '.') }}
                                </td>

                                <td class="px-3 py-3 text-right">-</td>

                                <td class="px-4 py-3 text-right">
                                    Rp{{ number_format($totalPendapatanHarian, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Online and Offline --}}
            <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 xl:col-span-2">

                <div class="border-b border-[#DEBBA5]/60 px-4 py-3">
                    <h2 class="text-xs font-bold">
                        Pesanan Online dan Offline
                    </h2>
                    <p class="mt-1 text-[9px] text-[#6E402E]/50">
                        Berdasarkan pesanan selesai pada periode terpilih
                    </p>
                </div>

                <div class="space-y-6 p-4">

                    {{-- Online --}}
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <span class="text-[10px] font-semibold">Online</span>

                            <span class="text-[10px] font-bold">
                                {{ number_format($pesananOnline, 0, ',', '.') }}
                                <span class="font-normal text-[#6E402E]/50">
                                    ({{ number_format($persentaseOnline, 1, ',', '.') }}%)
                                </span>
                            </span>
                        </div>

                        <div class="h-2 overflow-hidden rounded-full bg-[#DEBBA5]/35">
                            <div
                                class="h-full rounded-full bg-[#B87550] transition-all"
                                style="width: {{ $persentaseOnline }}%"
                            ></div>
                        </div>
                    </div>

                    {{-- Offline --}}
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <span class="text-[10px] font-semibold">Offline</span>

                            <span class="text-[10px] font-bold">
                                {{ number_format($pesananOffline, 0, ',', '.') }}
                                <span class="font-normal text-[#6E402E]/50">
                                    ({{ number_format($persentaseOffline, 1, ',', '.') }}%)
                                </span>
                            </span>
                        </div>

                        <div class="h-2 overflow-hidden rounded-full bg-[#DEBBA5]/35">
                            <div
                                class="h-full rounded-full bg-[#6E402E] transition-all"
                                style="width: {{ $persentaseOffline }}%"
                            ></div>
                        </div>
                    </div>

                    <div class="border-t border-[#DEBBA5]/50 pt-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[9px] text-[#6E402E]/55">
                                Total pesanan selesai
                            </span>

                            <span class="text-xs font-bold">
                                {{ number_format($pesananOnline + $pesananOffline, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                </div>
            </div>

        </section>

        {{-- Best Selling Menu and Low Stock --}}
        <section class="grid grid-cols-1 gap-4 xl:grid-cols-5">

            {{-- Best Selling Menu --}}
            <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 xl:col-span-3">

                <div class="flex items-center justify-between border-b border-[#DEBBA5]/60 px-4 py-3">
                    <div>
                        <h2 class="text-xs font-bold">Menu Terlaris</h2>
                        <p class="mt-1 text-[9px] text-[#6E402E]/50">
                            Berdasarkan jumlah menu terjual pada periode terpilih
                        </p>
                    </div>

                    <a
                        href="{{ route('manager.kelola-menu') }}"
                        class="text-[9px] font-medium text-[#6E402E]/65 transition hover:text-[#6E402E]"
                    >
                        Kelola Menu
                    </a>
                </div>

                <div class="space-y-4 p-4">

                    @forelse ($menuTerlaris as $index => $menu)
                        @php
                            $barWidth = $penjualanMenuTerbanyak > 0
                                ? ($menu->total_terjual / $penjualanMenuTerbanyak) * 100
                                : 0;
                        @endphp

                        <div class="flex items-center gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#DEBBA5]/50 text-[10px] font-bold">
                                {{ $index + 1 }}
                            </span>

                            <div class="min-w-0 flex-1">
                                <div class="mb-1.5 flex items-center justify-between gap-3">
                                    <p class="truncate text-[10px] font-semibold">
                                        {{ $menu->nama_menu }}
                                    </p>

                                    <p class="shrink-0 text-[9px] font-bold">
                                        {{ number_format($menu->total_terjual, 0, ',', '.') }} terjual
                                    </p>
                                </div>

                                <div class="h-1.5 overflow-hidden rounded-full bg-[#DEBBA5]/35">
                                    <div
                                        class="h-full rounded-full bg-[#B87550]"
                                        style="width: {{ $barWidth }}%"
                                    ></div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-[10px] text-[#6E402E]/50">
                            Belum ada data menu terjual pada periode ini.
                        </div>
                    @endforelse

                </div>
            </div>

            {{-- Low Stock --}}
            <div class="overflow-hidden rounded-xl border border-[#DEBBA5]/80 bg-white/75 xl:col-span-2">

                <div class="flex items-center justify-between border-b border-[#DEBBA5]/60 px-4 py-3">
                    <div>
                        <h2 class="text-xs font-bold">Stok Bahan Menipis</h2>
                        <p class="mt-1 text-[9px] text-[#6E402E]/50">
                            Stok mencapai atau di bawah batas minimum
                        </p>
                    </div>

                    <a
                        href="{{ route('manager.kelola-bahan') }}"
                        class="text-[9px] font-medium text-[#6E402E]/65 transition hover:text-[#6E402E]"
                    >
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

                        <tbody class="divide-y divide-[#DEBBA5]/35">
                            @forelse ($bahanMenipis as $ingredient)
                                <tr class="text-[9px]">
                                    <td class="px-3 py-3 font-semibold">
                                        {{ $ingredient->nama_bahan }}
                                    </td>

                                    <td class="px-3 py-3">
                                        {{ number_format((float) $ingredient->stok, 3, ',', '.') }}
                                        {{ $ingredient->satuan_dasar }}
                                    </td>

                                    <td class="px-3 py-3">
                                        {{ number_format((float) $ingredient->stok_minimum, 3, ',', '.') }}
                                        {{ $ingredient->satuan_dasar }}
                                    </td>

                                    <td class="px-3 py-3 text-center">
                                        <span class="inline-flex rounded-full bg-red-100 px-2 py-1 text-[8px] font-bold text-red-700">
                                            Menipis
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-3 py-8 text-center text-[10px] text-[#6E402E]/50">
                                        Semua stok bahan masih aman.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </section>

    </main>
</div>

</body>
</html>