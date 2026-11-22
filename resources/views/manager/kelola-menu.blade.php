
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu | Kedai Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F8F3ED] text-[#6E402E]">

    <div class="flex h-screen w-full overflow-hidden">

        <x-sidebar-manager />

        <main class="flex h-screen min-h-0 min-w-0 flex-1 flex-col overflow-y-auto px-5 py-6 sm:px-7 lg:px-9">

            {{-- Header --}}
            <header class="mb-6 flex shrink-0 flex-col justify-between gap-4 xl:flex-row xl:items-center">
                <div>
                    <h1 class="text-xl font-bold tracking-tight">Kelola Menu</h1>
                    <p class="mt-1 text-xs text-[#6E402E]/55">
                        Kelola daftar menu dan informasi harga jual kedai.
                    </p>
                </div>

                <a href="{{ route('manager.tambah-menu') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#6E402E] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#543020]">
                    <span class="text-base">+</span>
                    Tambah Menu
                </a>
            </header>

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="mb-4 shrink-0 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 shrink-0 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Laporan Import --}}
            @include('manager.import.report')

            {{-- Import CSV --}}
            <section class="mb-5 shrink-0 rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">
                @include('manager.import.forms', [
                    'action' => route('manager.import.menu'),
                    'label' => 'Menu',
                    'template' => 'menu.csv'
                ])
            </section>

            {{-- Filter --}}
            <section class="mb-5 shrink-0 rounded-xl border border-[#DEBBA5]/80 bg-white/75 p-4">

                <div class="mb-3">
                    <h2 class="text-xs font-bold">Pencarian dan Filter</h2>
                    <p class="mt-1 text-[9px] text-[#6E402E]/50">
                        Temukan menu berdasarkan nama, kategori, dan status.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-3 lg:grid-cols-3">

                    <div>
                        <label for="searchMenu" class="mb-1.5 block text-[10px] font-semibold">
                            Cari Menu
                        </label>

                        <input
                            type="text"
                            id="searchMenu"
                            placeholder="Masukkan nama menu..."
                            class="w-full rounded-lg border border-[#DEBBA5] bg-white px-3 py-2.5 text-xs outline-none transition placeholder:text-[#6E402E]/40 focus:border-[#6E402E]"
                        >
                    </div>

                    <div>
                        <label for="filterKategori" class="mb-1.5 block text-[10px] font-semibold">
                            Kategori
                        </label>

                        <select
                            id="filterKategori"
                            class="w-full rounded-lg border border-[#DEBBA5] bg-white px-3 py-2.5 text-xs outline-none focus:border-[#6E402E]"
                        >
                            <option value="">Semua kategori</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->nama_kategori }}">
                                    {{ $category->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="filterStatus" class="mb-1.5 block text-[10px] font-semibold">
                            Status
                        </label>

                        <select
                            id="filterStatus"
                            class="w-full rounded-lg border border-[#DEBBA5] bg-white px-3 py-2.5 text-xs outline-none focus:border-[#6E402E]"
                        >
                            <option value="">Semua status</option>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>

                </div>
            </section>

            {{-- Tabel Menu --}}
            <section class="mb-5 shrink-0 overflow-hidden rounded-xl border border-[#DEBBA5]/80 bg-white/75">

                {{-- Header Tabel --}}
                <div class="border-b border-[#DEBBA5]/60 px-4 py-3">
                    <h2 class="text-xs font-bold">Daftar Menu</h2>
                    <p class="mt-1 text-[9px] text-[#6E402E]/50">
                        Informasi harga, kategori, resep, dan status menu.
                    </p>
                </div>

                {{-- Isi Tabel --}}
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[850px] border-collapse text-left">

                        <thead class="bg-[#DEBBA5]/20">
                            <tr class="text-[9px] font-semibold uppercase tracking-wide text-[#6E402E]/70">
                                <th class="px-4 py-3">Nama Menu</th>
                                <th class="px-4 py-3">Kategori</th>
                                <th class="px-4 py-3">Harga Jual</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Resep</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#DEBBA5]/35 text-xs">

                            @forelse ($menus as $menu)

                                @php
                                    $hpp = $menu->hpp();
                                    $margin = (float) $menu->harga - $hpp;
                                @endphp

                                <tr
                                    class="menu-row transition hover:bg-[#F8F3ED]/70"
                                    data-nama="{{ strtolower($menu->nama_menu) }}"
                                    data-kategori="{{ $menu->kategori?->nama_kategori }}"
                                    data-status="{{ $menu->tersedia ? 'aktif' : 'nonaktif' }}"
                                >

                                    <td class="px-4 py-4 font-semibold">
                                        {{ $menu->nama_menu }}
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $menu->kategori?->nama_kategori ?? '-' }}
                                    </td>

                                    <td class="px-4 py-4">
                                        <p class="font-semibold">
                                            Rp{{ number_format((float) $menu->harga, 0, ',', '.') }}
                                        </p>

                                        <p class="mt-1 text-[10px] text-[#6E402E]/55">
                                            HPP: Rp{{ number_format($hpp, 0, ',', '.') }}
                                            · Margin: Rp{{ number_format($margin, 0, ',', '.') }}
                                        </p>
                                    </td>

                                    <td class="px-4 py-4">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-semibold
                                            {{ $menu->tersedia
                                                ? 'bg-green-100 text-green-700'
                                                : 'bg-gray-100 text-gray-600' }}">

                                            {{ $menu->tersedia ? 'Aktif' : 'Nonaktif' }}

                                        </span>
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $menu->recipe?->nama_resep ?? 'Belum dipilih' }}
                                    </td>

                                    <td class="px-4 py-4">
                                        <div class="flex items-center justify-center gap-2">

                                            <a
                                                href="{{ route('manager.menu.edit', $menu) }}"
                                                class="rounded-lg bg-[#6E402E] px-3 py-2 text-[10px] font-semibold text-white transition hover:bg-[#543020]"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                method="POST"
                                                action="{{ route('manager.menu.toggle', $menu) }}"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="rounded-lg border px-3 py-2 text-[10px] font-semibold transition
                                                        {{ $menu->tersedia
                                                            ? 'border-amber-200 bg-amber-50 text-amber-700 hover:bg-amber-100'
                                                            : 'border-green-200 bg-green-50 text-green-700 hover:bg-green-100' }}"
                                                >
                                                    {{ $menu->tersedia ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="px-4 py-10 text-center text-xs text-[#6E402E]/50">
                                        Belum ada menu.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>

                </div>

                {{-- Pagination Custom --}}
                @if ($menus->hasPages())

                    <div class="border-t border-[#DEBBA5]/60 px-4 py-4">

                        <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">

                            {{-- Informasi Jumlah Data --}}
                            <p class="text-xs text-[#6E402E]/60">
                                Menampilkan

                                <span class="font-semibold text-[#6E402E]">
                                    {{ $menus->firstItem() }}
                                </span>

                                sampai

                                <span class="font-semibold text-[#6E402E]">
                                    {{ $menus->lastItem() }}
                                </span>

                                dari

                                <span class="font-semibold text-[#6E402E]">
                                    {{ $menus->total() }}
                                </span>

                                menu
                            </p>

                            {{-- Navigasi --}}
                            <div class="flex flex-wrap items-center justify-center gap-1">

                                {{-- Sebelumnya --}}
                                @if ($menus->onFirstPage())

                                    <span class="cursor-not-allowed rounded-lg border border-[#DEBBA5]/50 px-3 py-2 text-xs text-[#6E402E]/30">
                                        Sebelumnya
                                    </span>

                                @else

                                    <a
                                        href="{{ $menus->previousPageUrl() }}"
                                        class="rounded-lg border border-[#DEBBA5] bg-white px-3 py-2 text-xs font-medium text-[#6E402E] transition hover:bg-[#DEBBA5]/20"
                                    >
                                        Sebelumnya
                                    </a>

                                @endif

                                {{-- Nomor Halaman --}}
                                @foreach ($menus->getUrlRange(1, $menus->lastPage()) as $page => $url)

                                    @if ($page == $menus->currentPage())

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

                                {{-- Berikutnya --}}
                                @if ($menus->hasMorePages())

                                    <a
                                        href="{{ $menus->nextPageUrl() }}"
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

    {{-- JavaScript Pencarian dan Filter --}}
    <script>
        const cariMenu = document.getElementById('searchMenu');
        const filterKategori = document.getElementById('filterKategori');
        const filterStatus = document.getElementById('filterStatus');

        function filterMenu() {
            document.querySelectorAll('.menu-row').forEach(row => {
                const cocokNama = row.dataset.nama.includes(
                    cariMenu.value.toLowerCase()
                );

                const cocokKategori =
                    !filterKategori.value ||
                    row.dataset.kategori === filterKategori.value;

                const cocokStatus =
                    !filterStatus.value ||
                    row.dataset.status === filterStatus.value;

                row.hidden = !(cocokNama && cocokKategori && cocokStatus);
            });
        }

        cariMenu.addEventListener('input', filterMenu);
        filterKategori.addEventListener('change', filterMenu);
        filterStatus.addEventListener('change', filterMenu);
    </script>

</body>
</html>