<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="flex h-screen w-full overflow-hidden">

    <x-sidebar-manager />

    <main class="flex min-w-0 flex-1 flex-col">

            <header class="flex h-16 shrink-0 items-center justify-between bg-white px-6 lg:px-8">
                <div>
                    <h1 class="text-xl font-bold tracking-tight">Kelola Menu</h1>
                </div>
            </header>

            <section class="flex-1 p-6 lg:p-8">
                <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div class="w-full sm:max-w-md">
                        <label for="searchMenu" class="mb-2 block text-sm font-semibold text-[#6E402E]">
                            Cari menu
                        </label>

                        <input
                            type="text"
                            id="searchMenu"
                            placeholder="Nama menu..."
                            class="w-full rounded-lg border border-[#DEBBA5] bg-white px-4 py-2.5 text-sm text-[#6E402E] outline-none transition placeholder:text-[#A58F84] focus:border-[#6E402E] focus:ring-2 focus:ring-[#6E402E]/10"
                        >
                    </div>

                    @include('manager.import.report')

                    @include('manager.import.forms', [
                        'action' => route('manager.import.menu'),
                        'label' => 'Menu',
                        'template' => 'menu.csv'
                    ])

                    <a href="{{ route('manager.tambah-menu') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#6E402E] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#593323]">
                        <span class="text-lg leading-none">+</span>
                        Tambah Menu
                    </a>
                </div>

                <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center">
                    <div class="flex flex-wrap items-center gap-2">
                        <label for="filterKategori" class="text-sm font-semibold text-[#6E402E]">
                            Kategori
                        </label>

                        <select
                            id="filterKategori"
                            class="min-w-36 rounded-lg border border-[#DEBBA5] bg-white px-3 py-2 text-sm text-[#6E402E] outline-none focus:border-[#6E402E]"
                        >
                            <option value="">Semua kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->nama_kategori }}">{{ $category->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <label for="filterStatus" class="text-sm font-semibold text-[#6E402E]">
                            Status
                        </label>

                        <select
                            id="filterStatus"
                            class="min-w-36 rounded-lg border border-[#DEBBA5] bg-white px-3 py-2 text-sm text-[#6E402E] outline-none focus:border-[#6E402E]"
                        >
                            <option value="">Semua status</option>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="w-full overflow-x-auto rounded-xl border border-[#DEBBA5]/80 bg-white shadow-sm">
                    <table class="w-full min-w-[850px] border-collapse text-left">
                        <thead>
                            <tr class="bg-[#DEBBA5]/45 text-xs font-bold text-[#6E402E]">
                                <th class="px-5 py-4">Nama Menu</th>
                                <th class="px-5 py-4">Kategori</th>
                                <th class="px-5 py-4">Harga Jual</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4">Resep</th>
                                <th class="px-5 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($menus as $menu)
                                @php
                                    $hpp = $menu->hpp();
                                    $margin = (float) $menu->harga - $hpp;
                                @endphp
                                <tr class="menu-row border-t border-[#DEBBA5]/50 text-sm"
                                    data-nama="{{ strtolower($menu->nama_menu) }}"
                                    data-kategori="{{ $menu->kategori?->nama_kategori }}"
                                    data-status="{{ $menu->tersedia ? 'aktif' : 'nonaktif' }}">
                                    <td class="px-5 py-4 font-semibold text-[#6E402E]">{{ $menu->nama_menu }}</td>
                                    <td class="px-5 py-4 text-[#6E402E]">{{ $menu->kategori?->nama_kategori ?? '-' }}</td>
                                    <td class="px-5 py-4 text-[#6E402E]">
                                        <div>Jual: Rp{{ number_format((float) $menu->harga, 0, ',', '.') }}</div>
                                        <div class="text-xs text-[#8B7770]">HPP: Rp{{ number_format($hpp, 0, ',', '.') }} · Margin: Rp{{ number_format($margin, 0, ',', '.') }}</div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $menu->tersedia ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                            {{ $menu->tersedia ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-[#6E402E]">{{ $menu->recipe?->nama_resep ?? 'Belum dipilih' }}</td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-center gap-3">
                                            <a href="{{ route('manager.menu.edit', $menu) }}" class="font-semibold text-[#6E402E] hover:underline">Edit</a>
                                            <form method="POST" action="{{ route('manager.menu.toggle', $menu) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="font-semibold {{ $menu->tersedia ? 'text-amber-700' : 'text-green-700' }}">
                                                    {{ $menu->tersedia ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-5 py-10 text-center text-[#8B7770]">Belum ada menu.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </section>
        </main>

    </div>
    <script>
        const cariMenu = document.getElementById('searchMenu');
        const filterKategori = document.getElementById('filterKategori');
        const filterStatus = document.getElementById('filterStatus');

        function filterMenu() {
            document.querySelectorAll('.menu-row').forEach(row => {
                const cocokNama = row.dataset.nama.includes(cariMenu.value.toLowerCase());
                const cocokKategori = !filterKategori.value || row.dataset.kategori === filterKategori.value;
                const cocokStatus = !filterStatus.value || row.dataset.status === filterStatus.value;
                row.hidden = !(cocokNama && cocokKategori && cocokStatus);
            });
        }

        cariMenu.addEventListener('input', filterMenu);
        filterKategori.addEventListener('change', filterMenu);
        filterStatus.addEventListener('change', filterMenu);
    </script>
</body>
</html>
