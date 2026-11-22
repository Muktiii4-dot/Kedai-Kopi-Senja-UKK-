<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Bahan | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="flex h-screen w-full overflow-hidden">

    <x-sidebar-manager />

    <main class="flex min-h-screen min-w-0 flex-1 flex-col p-5 sm:p-7 lg:p-8">

        {{-- Notifikasi sukses --}}
        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi error --}}
        @if (session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- Hasil sinkronisasi Supplier --}}
        @if (session('sync_result'))
            @php
                $result = session('sync_result');
            @endphp

            <div class="mb-5 rounded-xl border border-[#DEBBA5] bg-white p-4">
                <h3 class="mb-3 text-sm font-bold text-[#6E402E]">
                    Hasil Sinkronisasi Supplier
                </h3>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div class="rounded-lg bg-green-50 p-3">
                        <p class="text-xs text-green-700">
                            Harga diperbarui
                        </p>

                        <p class="mt-1 text-xl font-bold text-green-800">
                            {{ $result['updated'] }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-yellow-50 p-3">
                        <p class="text-xs text-yellow-700">
                            Dilewati
                        </p>

                        <p class="mt-1 text-xl font-bold text-yellow-800">
                            {{ $result['skipped'] }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-red-50 p-3">
                        <p class="text-xs text-red-700">
                            Tidak cocok
                        </p>

                        <p class="mt-1 text-xl font-bold text-red-800">
                            {{ count($result['unmatched']) }}
                        </p>
                    </div>
                </div>

                <p class="mt-3 text-xs text-[#6E402E]/70">
                    Data Supplier diperbarui pada:
                    {{ $result['supplier_date'] }}
                </p>

                @if (count($result['unmatched']) > 0)
                    <div class="mt-4 border-t border-[#DEBBA5]/60 pt-3">
                        <p class="mb-2 text-xs font-bold text-[#6E402E]">
                            Bahan yang belum cocok:
                        </p>

                        <ul class="space-y-1 text-xs text-red-700">
                            @foreach ($result['unmatched'] as $item)
                                <li>
                                    {{ $item['kode'] }} —
                                    {{ $item['nama'] }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        <header class="mb-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-bold tracking-tight">Kelola Bahan</h1>
            </div>

            <div class="flex flex-wrap items-center gap-2">

                <form
                    action="{{ route('manager.supplier.sync') }}"
                    method="POST"
                    onsubmit="return confirm('Sinkronkan harga bahan dengan data terbaru dari Supplier?')"
                >
                    @csrf

                    <button
                        type="submit"
                        class="flex items-center gap-2 rounded-lg bg-[#6E402E] px-3.5 py-2.5 text-[10px] font-semibold text-white transition hover:bg-[#543020]"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="14"
                            height="14"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M20 7v5h-5"/>
                            <path d="M4 17v-5h5"/>
                            <path d="M5.6 9a7 7 0 0 1 11.5-2L20 12"/>
                            <path d="M4 12l2.9 5a7 7 0 0 0 11.5-2"/>
                        </svg>

                        Sinkronkan Harga Supplier
                    </button>
                </form>

                <button type="button" onclick="" class="flex item-center gap-2 rounded-lg border border-[#6E402E]/25 bg-white px-3.5 py-2.5 text-[10px] font-semibold text-[#6E402E] transition hover:bg-[#DEBBA5]/30">
                    Catat Stok Masuk
                </button>

                @include('manager.import.report')

                @include('manager.import.forms', [
                    'action' => route('manager.import.bahan'),
                    'label' => 'Bahan',
                    'template' => 'bahan.csv'
                ])

                <a href="{{ route('manager.tambah-bahan') }}" class="flex item-center gap-2 rounded-lg border border-[#6E402E]/25 bg-white px-3.5 py-2.5 text-[10px] font-semibold text-[#6E402E] transition hover:bg-[#DEBBA5]/30">
                    <span class="text-lg leading-none">+</span>
                    Tambah Bahan
                </a>
            </div>
        </header>

        <section class="mb-5 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">
                <p class="text-[10px] font-medium text-[#6E402E]/60">Total Jenis Bahan</p>
                <p class="text-2xl font-semibold text-[#6E402E]">{{ $totalBahan }}</p>
                <div class="mt-2 flex items-center justify-between">
                    <div>
                        <p class="mt-0.5 text-[9px] text-[#6E402E]/50">Terdaftar</p>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">
                <p class="text-[10px] font-medium text-[#6E402E]/60">Stok Menipis</p>
                <p class="text-2xl font-semibold text-[#6E402E]">{{ $stokMenipis }}</p>
                <div class="mt-2 flex items-center justify-between">
                    <div>
                        <p class="mt-0.5 text-[9px] text-[#6E402E]/50">Terdaftar</p>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">
                <p class="text-[10px] font-medium text-[#6E402E]/60">Pembelian Bulan Ini</p>

                <div class="mt-2 flex items-center justify-between">
                    <div>
                        
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">
                <p class="text-[10px] font-medium text-[#6E402E]/60">Kenaikan Harga Supplier</p>

                <div class="mt-2 flex items-center justify-between">
                    <div>
                        <p class="mt-0.5 text-[9px] text-[#6E402E]/50">Bulan Ini</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-xl border border-[#DEBBA5]/80 bg-white/75">
            <div class="flex flex-col gap-3 border-b border-[#DEBBA5]/60 p-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-wrap items-center gap-2">
                    <div class="relative w-full sm:w-[230px]">
                        <input type="text" id="cariBahan" placeholder="Cari Nama Bahan..." class="w-full rounded-lg border border-[#DEBBA5] bg-white py-2 pl-9 pr-3 text-[10px] text-[#6E402E] placeholder:text-[#6E402E]/40 outline-none transition focus:border-[#6E402E]">
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button" data-filter="semua" class="filter-button rounded-full border border-[#6E402E] bg-[#6E402E] px-3 py-1.5 text-[9px] font-semibold text-white">
                            Semua
                        </button>

                        <button type="button" data-filter="aman" class="filter-button rounded-full border border-[#6E402E] bg-[#6E402E] px-3 py-1.5 text-[9px] font-semibold text-white">
                            Aman
                        </button>

                        <button type="button" data-filter="menipis" class="filter-button rounded-full border border-[#6E402E] bg-[#6E402E] px-3 py-1.5 text-[9px] font-semibold text-white">
                            Menipis
                        </button>

                        <button type="button" data-filter="Habis" class="filter-button rounded-full border border-[#6E402E] bg-[#6E402E] px-3 py-1.5 text-[9px] font-semibold text-white">
                            Habis
                        </button>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left">
                    <thead class="bg-[#6E402E]/10">
                        <tr class="text-[10px] font-semibold text-[#6E402E]/75">
                            <th class="px-4 py-3">Bahan</th>
                            <th class="px-3 py-3">Stok</th>
                            <th class="px-3 py-3">Stok Minimum</th>
                            <th class="px-3 py-3">Harga Satuan</th>
                            <th class="px-3 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ingredients as $ingredient)
                            <tr>
                                <td class="px-4 py-3">{{ $ingredient->nama_bahan }}</td>
                                <td class="px-4 py-3">{{ $ingredient->stok }}</td>
                                <td class="px-4 py-3">{{ $ingredient->stok_minimum }}</td>
                                <td class="px-4 py-3">Rp {{ number_format((float) $ingredient->harga_satuan, 2, ',', '.') }}</td>
                                <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('manager.bahan.edit', $ingredient->id) }}"
                                    class="inline-flex items-center gap-1 rounded-lg bg-[#6E402E] px-3 py-2 text-xs font-medium text-white hover:bg-[#543020] transition">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            width="14" height="14"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M12 20h9"/>
                                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                        </svg>
                                        Edit
                                    </a>

                                    <form action="{{ route('manager.bahan.destroy', $ingredient->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus bahan ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex items-center gap-1 rounded-lg border border-red-300 bg-red-50 px-3 py-2 text-xs font-medium text-red-600 hover:bg-red-100 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                width="14" height="14"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M3 6h18"/>
                                                <path d="M8 6V4h8v2"/>
                                                <path d="m19 6-1 14H6L5 6"/>
                                                <path d="M10 11v6"/>
                                                <path d="M14 11v6"/>
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada data bahan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    </div>
</body>
</html>