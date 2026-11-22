<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Resep | Kedai Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F3ED] text-[#6E402E]">
    <div class="flex h-screen w-full overflow-hidden">
        <x-sidebar-manager />

        {{-- PERBAIKAN: tanpa flex-col agar section tidak menyusut/terpotong --}}
        <main class="h-screen min-h-0 min-w-0 flex-1 overflow-y-auto px-5 py-6 sm:px-7 lg:px-9">

            {{-- Header --}}
            <header class="mb-6 flex shrink-0 flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-xl font-bold tracking-tight">Kelola Resep</h1>
                    <p class="mt-1 text-xs text-[#6E402E]/55">
                        Kelola komposisi bahan dan resep untuk setiap menu.
                    </p>
                </div>

                <a href="{{ route('manager.tambah-resep') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#6E402E] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#543020]">
                    <span class="text-base">+</span>
                    Tambah Resep
                </a>
            </header>

            @if(session('success'))
                <div class="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-xs text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Laporan import --}}
            @include('manager.import.report')

            {{-- Import CSV --}}
            <section class="mb-5 shrink-0 rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">
                @include('manager.import.forms', [
                    'action' => route('manager.import.resep'),
                    'label' => 'Resep',
                    'template' => 'resep.csv'
                ])
            </section>

            {{-- Daftar resep --}}
            <section class="mb-5 shrink-0 overflow-hidden rounded-xl border border-[#DEBBA5]/80 bg-white/75">
                <div class="border-b border-[#DEBBA5]/60 px-4 py-3">
                    <h2 class="text-xs font-bold">Daftar Resep</h2>
                    <p class="mt-1 text-[9px] text-[#6E402E]/50">
                        Informasi komposisi bahan, HPP, dan menu yang menggunakan resep.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] text-left">
                        <thead class="bg-[#DEBBA5]/20">
                            <tr class="text-[9px] font-semibold uppercase tracking-wide text-[#6E402E]/70">
                                <th class="px-4 py-3">Nama Resep</th>
                                <th class="px-4 py-3">Bahan</th>
                                <th class="px-4 py-3">HPP</th>
                                <th class="px-4 py-3">Dipakai Menu</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#DEBBA5]/35 text-xs">
                            @forelse($recipes as $recipe)
                                <tr class="align-top transition hover:bg-[#F8F3ED]/70">
                                    <td class="px-4 py-4 font-semibold">
                                        {{ $recipe->nama_resep }}
                                    </td>

                                    <td class="px-4 py-4">
                                        @forelse($recipe->ingredients as $ingredient)
                                            <div class="mb-1 last:mb-0">
                                                <span class="font-medium">
                                                    {{ $ingredient->nama_bahan }}
                                                </span>
                                                <span class="text-[10px] text-[#6E402E]/55">
                                                    — {{ number_format((float) $ingredient->pivot->jumlah_bahan, 2, ',', '.') }}
                                                    {{ $ingredient->satuan_dasar }}
                                                </span>
                                            </div>
                                        @empty
                                            <span class="text-[#6E402E]/45">Belum ada bahan</span>
                                        @endforelse
                                    </td>

                                    <td class="px-4 py-4 font-semibold">
                                        Rp{{ number_format($recipe->hpp(), 0, ',', '.') }}
                                    </td>

                                    <td class="px-4 py-4">
                                        @if($recipe->menus->isEmpty())
                                            <span class="text-[10px] italic text-[#6E402E]/45">
                                                Belum digunakan
                                            </span>
                                        @else
                                            <div class="flex max-w-xs flex-wrap gap-1.5">
                                                @foreach($recipe->menus as $menu)
                                                    <span class="inline-flex rounded-full border border-[#DEBBA5]/70 bg-[#DEBBA5]/20 px-2.5 py-1 text-[10px] font-medium">
                                                        {{ $menu->nama_menu }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('manager.resep.edit', $recipe) }}"
                                                class="rounded-lg bg-[#6E402E] px-3 py-2 text-[10px] font-semibold text-white transition hover:bg-[#543020]">
                                                Edit
                                            </a>

                                            <form method="POST"
                                                action="{{ route('manager.resep.destroy', $recipe) }}"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus resep ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-[10px] font-semibold text-red-600 transition hover:bg-red-100">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-10 text-center">
                                        <p class="text-xs font-semibold">Belum ada resep.</p>
                                        <p class="mt-1 text-[10px] text-[#6E402E]/50">
                                            Silakan tambahkan resep untuk mulai mengelola komposisi bahan.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{-- Pagination --}}
                @if ($recipes->hasPages())
                    <div class="border-t border-[#DEBBA5]/60 px-4 py-4">
                        <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">

                            <p class="text-xs text-[#6E402E]/60">
                                Menampilkan
                                <span class="font-semibold text-[#6E402E]">{{ $recipes->firstItem() }}</span>
                                sampai
                                <span class="font-semibold text-[#6E402E]">{{ $recipes->lastItem() }}</span>
                                dari
                                <span class="font-semibold text-[#6E402E]">{{ $recipes->total() }}</span>
                                resep
                            </p>

                            <div class="flex flex-wrap items-center justify-center gap-1">

                                @if ($recipes->onFirstPage())
                                    <span class="cursor-not-allowed rounded-lg border border-[#DEBBA5]/50 px-3 py-2 text-xs text-[#6E402E]/30">
                                        Sebelumnya
                                    </span>
                                @else
                                    <a href="{{ $recipes->previousPageUrl() }}"
                                        class="rounded-lg border border-[#DEBBA5] bg-white px-3 py-2 text-xs font-medium text-[#6E402E] transition hover:bg-[#DEBBA5]/20">
                                        Sebelumnya
                                    </a>
                                @endif

                                @foreach ($recipes->getUrlRange(1, $recipes->lastPage()) as $page => $url)
                                    @if ($page == $recipes->currentPage())
                                        <span class="rounded-lg border border-[#6E402E] bg-[#6E402E] px-3 py-2 text-xs font-semibold text-white">
                                            {{ $page }}
                                        </span>
                                    @else
                                        <a href="{{ $url }}"
                                            class="rounded-lg border border-[#DEBBA5] bg-white px-3 py-2 text-xs font-medium text-[#6E402E] transition hover:bg-[#DEBBA5]/20">
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endforeach

                                @if ($recipes->hasMorePages())
                                    <a href="{{ $recipes->nextPageUrl() }}"
                                        class="rounded-lg border border-[#DEBBA5] bg-white px-3 py-2 text-xs font-medium text-[#6E402E] transition hover:bg-[#DEBBA5]/20">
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