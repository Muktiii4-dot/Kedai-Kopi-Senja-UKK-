@php
    $filters = [
        'semua' => 'Semua',
        'aman' => 'Aman',
        'menipis' => 'Menipis',
        'habis' => 'Habis',
    ];

    // Hilangkan nol berlebih: 5000.000 => 5.000, 0.000 => 0
    $fmt = function ($n) {
        return rtrim(rtrim(number_format((float) $n, 3, ',', '.'), '0'), ',');
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Bahan | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F8F3ED] text-[#6E402E]">

    <div class="flex h-screen w-full overflow-hidden">

        <x-sidebar-manager />

        {{-- PERBAIKAN: hapus "flex flex-col" agar section tidak menyusut dan terpotong --}}
        <main class="h-screen min-h-0 min-w-0 flex-1 overflow-y-auto px-5 py-6 sm:px-7 lg:px-9">

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Hasil Sinkronisasi Supplier --}}
            @if ($result = session('sync_result'))

                <section class="mb-5 shrink-0 rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">

                    <div class="mb-4">
                        <h2 class="text-sm font-bold">
                            Hasil Sinkronisasi Supplier
                        </h2>

                        <p class="mt-1 text-xs text-[#6E402E]/55">
                            Ringkasan pembaruan harga bahan.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">

                        <div class="rounded-lg border border-green-200 bg-green-50 p-4">
                            <p class="text-xs text-green-700">Harga diperbarui</p>
                            <p class="mt-1 text-2xl font-bold text-green-800">
                                {{ $result['updated'] }}
                            </p>
                        </div>

                        <div class="rounded-lg border border-amber-200 bg-amber-50 p-4">
                            <p class="text-xs text-amber-700">Dilewati</p>
                            <p class="mt-1 text-2xl font-bold text-amber-800">
                                {{ $result['skipped'] }}
                            </p>
                        </div>

                        <div class="rounded-lg border border-red-200 bg-red-50 p-4">
                            <p class="text-xs text-red-700">Tidak cocok</p>
                            <p class="mt-1 text-2xl font-bold text-red-800">
                                {{ count($result['unmatched']) }}
                            </p>
                        </div>

                    </div>

                    <p class="mt-3 text-xs text-[#6E402E]/65">
                        Data Supplier diperbarui pada:
                        {{ $result['supplier_date'] }}
                    </p>

                    @if (count($result['unmatched']) > 0)
                        <div class="mt-4 border-t border-[#DEBBA5]/50 pt-3">
                            <p class="mb-2 text-xs font-bold">
                                Bahan yang belum cocok:
                            </p>

                            <ul class="space-y-1 text-xs text-red-700">
                                @foreach ($result['unmatched'] as $item)
                                    <li>{{ $item['kode'] }} — {{ $item['nama'] }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                </section>
            @endif

            {{-- Header --}}
            <header class="mb-6 flex shrink-0 flex-col justify-between gap-4 xl:flex-row xl:items-center">

                <div>
                    <h1 class="text-xl font-bold tracking-tight">
                        Kelola Bahan
                    </h1>

                    <p class="mt-1 text-xs text-[#6E402E]/55">
                        Kelola persediaan dan informasi bahan baku Kedai Kopi Senja.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">

                    {{-- Sinkronisasi Supplier --}}
                    <form
                        action="{{ route('manager.supplier.sync') }}"
                        method="POST"
                        onsubmit="return confirm('Sinkronkan harga bahan dengan data terbaru dari Supplier?')"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 rounded-lg bg-[#6E402E] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#543020]"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7v5h-5M4 17v-5h5M5.6 9a7 7 0 0 1 11.5-2L20 12M4 12l2.9 5a7 7 0 0 0 11.5-2"/>
                            </svg>
                            Sinkronkan Supplier
                        </button>
                    </form>

                    {{-- Catat Stok --}}
                    <button
                        type="button"
                        class="inline-flex items-center rounded-lg border border-[#DEBBA5] bg-white px-4 py-2.5 text-xs font-semibold text-[#6E402E] transition hover:bg-[#DEBBA5]/20"
                    >
                        Catat Stok Masuk
                    </button>

                    {{-- Tambah Bahan --}}
                    <a
                        href="{{ route('manager.tambah-bahan') }}"
                        class="inline-flex items-center gap-2 rounded-lg border border-[#DEBBA5] bg-white px-4 py-2.5 text-xs font-semibold text-[#6E402E] transition hover:bg-[#DEBBA5]/20"
                    >
                        <span class="text-base">+</span>
                        Tambah Bahan
                    </a>

                </div>
            </header>

            {{-- Laporan Import --}}
            @include('manager.import.report')

            {{-- Import CSV --}}
            <section class="mb-5 shrink-0 rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">
                @include('manager.import.forms', [
                    'action' => route('manager.import.bahan'),
                    'label' => 'Bahan',
                    'template' => 'bahan.csv'
                ])
            </section>

            {{-- Statistik --}}
            <section class="mb-5 grid shrink-0 grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">
                    <p class="text-[10px] font-medium text-[#6E402E]/60">
                        Total Jenis Bahan
                    </p>
                    <p class="mt-2 text-2xl font-bold">{{ $totalBahan }}</p>
                    <p class="mt-1 text-[9px] text-[#6E402E]/50">
                        Bahan terdaftar
                    </p>
                </div>

                <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">
                    <p class="text-[10px] font-medium text-[#6E402E]/60">
                        Stok Menipis
                    </p>
                    <p class="mt-2 text-2xl font-bold">{{ $stokMenipis }}</p>
                    <p class="mt-1 text-[9px] text-[#6E402E]/50">
                        Perlu diperhatikan
                    </p>
                </div>

                <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">
                    <p class="text-[10px] font-medium text-[#6E402E]/60">
                        Pembelian Bulan Ini
                    </p>
                    <p class="mt-2 text-2xl font-bold">—</p>
                    <p class="mt-1 text-[9px] text-[#6E402E]/50">
                        Ringkasan pembelian
                    </p>
                </div>

                <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">
                    <p class="text-[10px] font-medium text-[#6E402E]/60">
                        Kenaikan Harga Supplier
                    </p>
                    <p class="mt-2 text-2xl font-bold">—</p>
                    <p class="mt-1 text-[9px] text-[#6E402E]/50">
                        Perubahan bulan ini
                    </p>
                </div>

            </section>

            {{-- Tabel Bahan --}}
            {{-- PERBAIKAN: tambah shrink-0 agar section tidak menyusut dan pagination tidak terpotong --}}
            <section class="mb-5 shrink-0 overflow-hidden rounded-xl border border-[#DEBBA5]/80 bg-white/75">

                {{-- Header Tabel --}}
                <div class="border-b border-[#DEBBA5]/60 px-4 py-3">
                    <h2 class="text-xs font-bold">Daftar Bahan</h2>
                    <p class="mt-1 text-[9px] text-[#6E402E]/50">
                        Informasi stok dan harga bahan baku.
                    </p>
                </div>

                {{-- Pencarian dan Filter --}}
                <form
                    method="GET"
                    action="{{ route('manager.kelola-bahan') }}"
                    class="flex flex-col gap-3 border-b border-[#DEBBA5]/50 p-4 sm:flex-row sm:items-center sm:justify-between"
                >

                    <div class="flex flex-col gap-2 sm:flex-row">

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama bahan..."
                            class="w-full rounded-lg border border-[#DEBBA5] bg-white px-3 py-2.5 text-xs text-[#6E402E] outline-none transition placeholder:text-[#6E402E]/40 focus:border-[#6E402E] sm:max-w-xs"
                        >

                        <button
                            type="submit"
                            class="rounded-lg bg-[#6E402E] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#543020]"
                        >
                            Cari
                        </button>

                    </div>

                    {{-- Filter --}}
                    <div class="flex flex-wrap items-center gap-2">

                        @foreach ($filters as $key => $label)
                            <button
                                type="submit"
                                name="filter"
                                value="{{ $key }}"
                                class="rounded-lg border px-3 py-2 text-[10px] font-semibold transition
                                    {{ ($filter ?? 'semua') === $key
                                        ? 'border-[#6E402E] bg-[#6E402E] text-white'
                                        : 'border-[#DEBBA5] bg-white text-[#6E402E] hover:bg-[#DEBBA5]/20'
                                    }}"
                            >
                                {{ $label }}
                            </button>
                        @endforeach

                    </div>

                </form>

                {{-- Isi Tabel --}}
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[850px] text-left">

                        <thead class="bg-[#DEBBA5]/20">
                            <tr class="text-[9px] font-semibold uppercase tracking-wide text-[#6E402E]/70">
                                <th class="px-4 py-3">Bahan</th>
                                <th class="px-4 py-3">Stok</th>
                                <th class="px-4 py-3">Stok Minimum</th>
                                <th class="px-4 py-3">Harga Satuan</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#DEBBA5]/35 text-xs">

                            @forelse ($ingredients as $ingredient)
                                <tr class="transition hover:bg-[#F8F3ED]/70">

                                    <td class="px-4 py-4 font-semibold">
                                        {{ $ingredient->nama_bahan }}
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $fmt($ingredient->stok) }}
                                        {{ $ingredient->satuan_dasar }}
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $fmt($ingredient->stok_minimum) }}
                                        {{ $ingredient->satuan_dasar }}
                                    </td>

                                    <td class="px-4 py-4">
                                        Rp {{ number_format((float) $ingredient->harga_satuan, 2, ',', '.') }}
                                    </td>

                                    <td class="px-4 py-4">
                                        <div class="flex items-center justify-center gap-2">

                                            <a
                                                href="{{ route('manager.bahan.edit', $ingredient->id) }}"
                                                class="rounded-lg bg-[#6E402E] px-3 py-2 text-[10px] font-semibold text-white transition hover:bg-[#543020]"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                action="{{ route('manager.bahan.destroy', $ingredient->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus bahan ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-[10px] font-semibold text-red-600 transition hover:bg-red-100"
                                                >
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-10 text-center text-xs text-[#6E402E]/50">
                                        @if (request('search'))
                                            Bahan "{{ request('search') }}" tidak ditemukan.
                                        @else
                                            Belum ada data bahan.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>

                </div>

                {{-- Pagination --}}
                @if ($ingredients->hasPages())
                    <div class="border-t border-[#DEBBA5]/60 px-4 py-4">
                        <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">

                            {{-- Informasi Jumlah Data --}}
                            <p class="text-xs text-[#6E402E]/60">
                                Menampilkan
                                <span class="font-semibold text-[#6E402E]">
                                    {{ $ingredients->firstItem() }}
                                </span>
                                sampai
                                <span class="font-semibold text-[#6E402E]">
                                    {{ $ingredients->lastItem() }}
                                </span>
                                dari
                                <span class="font-semibold text-[#6E402E]">
                                    {{ $ingredients->total() }}
                                </span>
                                bahan
                            </p>

                            {{-- Navigasi --}}
                            <div class="flex flex-wrap items-center justify-center gap-1">

                                @if ($ingredients->onFirstPage())
                                    <span class="cursor-not-allowed rounded-lg border border-[#DEBBA5]/50 px-3 py-2 text-xs text-[#6E402E]/30">
                                        Sebelumnya
                                    </span>
                                @else
                                    <a
                                        href="{{ $ingredients->previousPageUrl() }}"
                                        class="rounded-lg border border-[#DEBBA5] bg-white px-3 py-2 text-xs font-medium text-[#6E402E] transition hover:bg-[#DEBBA5]/20"
                                    >
                                        Sebelumnya
                                    </a>
                                @endif

                                @foreach ($ingredients->getUrlRange(1, $ingredients->lastPage()) as $page => $url)
                                    @if ($page == $ingredients->currentPage())
                                        <span class="rounded-lg border border-[#6E402E] bg-[#6E402E] px-3 py-2 text-xs font-semibold text-white">
                                            {{ $page }}
                                        </span>
                                    @else
                                        <a
                                            href="{{ $url }}"
                                            class="rounded-lg border border-[#DEBBA5] bg-white px-3 py-2 text-xs font-medium text-[#6E402E] transition hover:bg-[#DEBBA5]/20"
                                        >
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endforeach

                                @if ($ingredients->hasMorePages())
                                    <a
                                        href="{{ $ingredients->nextPageUrl() }}"
                                        class="rounded-lg border border-[#DEBBA5] bg-white px-3 py-2 text-xs font-medium text-[#6E402E] transition hover:bg-[#DEBBA5]/20"
                                    >
                                        Berikutnya
                                    </a>
                                @else
                                    <span class="cursor-not-allowed rounded-lg border border-[#DEBBA5]/50 px-3 py-2 text-xs text-[#6E402E]/30">
                                        Berikutnya
                                    </span>
                                @endif

                            </div>
                        </div>
                    </div>
                @endif

            </section>
        </main>
    </div>

</body>
</html>