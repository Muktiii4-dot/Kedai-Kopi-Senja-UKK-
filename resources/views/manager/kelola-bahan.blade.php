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
        <header class="mb-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-bold tracking-tight">Kelola Bahan</h1>
            </div>

            <div class="flex flex-wrap items-center gap-2">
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
                                <td class="px-4 py-3">Rp {{ number_format($ingredient->harga_satuan, 0, ',', '.') }}</td>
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