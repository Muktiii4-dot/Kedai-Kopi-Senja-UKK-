<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Resep | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="flex h-screen w-full overflow-hidden">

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

    <main class="flex min-h-screen min-w-0 flex-1 flex-col">

        <header class="flex h-[76px] shrink-0 items-center justify-between  bg-white px-6 sm:px-8">
            <div>
                <h1 class="text-xl font-bold tracking-tight">Kelola Resep</h1>
            </div>
        </header>

        <div class="flex-1 space-y-6 overflow-y-auto p-6 sm:p-8">
            <section>
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div class="w-full sm:max-w-xs">
                        <label for="pencarianMenu" class="mb-1.5 block text-xs font-semibold text-[#6E402E]">
                            Cari menu
                        </label>
                        <input type="text" id="pencarianMenu" placeholder="Nama menu..."
                        class="w-full rounded-lg border border-[#DEBBA5] bg-white px-3 py-2.5 text-xs outline-none transition focus:border-[#6E402E] focus:ring-2 focus:ring-[#6E402E]/10">
                    </div>

                    <a href="{{ route('manager.tambah-resep') }}"
                        class="inline-flex items-center justify-center gap-2 self-start rounded-lg bg-[#6E402E] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#593323] sm:self-auto">
                        <span class="text-base leading-none">+</span>
                        Tambah Komposisi
                    </a>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-5 rounded-xl border border-[#DEBBA5]/70 bg-[#F3E9E1] p-5 sm:grid-cols-2">
                <div>
                    <label for="pilihMenu" class="mb-2 block text-xs font-bold text-[#6E402E]">
                        Pilih Menu
                    </label>

                    <select
                        id="pilihMenu"
                        class="w-full rounded-lg border border-[#DEBBA5] bg-white px-3 py-2.5 text-xs outline-none transition focus:border-[#6E402E]"
                        onchange="window.location.href = this.value
                            ? '{{ url('/kelola-resep/manager') }}?menu=' + this.value
                            : '{{ url('/kelola-resep/manager') }}'"
                    >
                        <option value="">Pilih menu</option>

                        @foreach ($menus as $menu)
                            <option
                                value="{{ $menu->id }}"
                                @selected(request('menu') == $menu->id)
                            >
                                {{ $menu->nama_menu }}
                            </option>
                        @endforeach
                    </select>

                    <p class="mt-2 text-[10px] text-[#8B7770]">
                        Pilih menu untuk melihat komposisi bahan yang digunakan.
                    </p>
                </div>

                <div>
                    <p class="mb-2 text-xs font-bold text-[#6E402E]">
                        Status Resep
                    </p>

                    <div class="flex items-center gap-2">
                        <span class="text-sm font-semibold text-[#6E402E]">
                            Belum dipilih
                        </span>
                    </div>

                    <p class="mt-2 text-[10px] text-[#8B7770]">
                        Jumlah bahan terdaftar akan ditampilkan setelah menu dipilih.
                    </p>
                </div>
            </section>

            <section>
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-[#6E402E]">
                        Komposisi Bahan
                    </h2>
                </div>

                <div class="overflow-hidden rounded-xl border border-[#DEBBA5]/80 bg-white">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[680px] text-left">
                            <thead class="bg-[#DEBBA5]/50">
                                <tr class="text-[10px] font-bold text-[#6E402E]">
                                    <th class="px-4 py-3">Bahan Baku</th>
                                    <th class="px-4 py-3">Takaran per Porsi</th>
                                    <th class="px-4 py-3">Satuan</th>
                                    <th class="px-4 py-3">Harga Bahan</th>
                                    <th class="px-4 py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="komposisiBody" class="divide-y divide-[#DEBBA5]/50 text-[10px]">
                                @if (!$menuDipilih)
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-[#8B7770]">
                                            Silakan pilih menu terlebih dahulu.
                                        </td>
                                    </tr>

                                @elseif ($menuDipilih->recipes->isEmpty())
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-[#8B7770]">
                                            Belum ada komposisi bahan untuk menu ini.
                                            <a href="{{ route('manager.tambah-resep', ['menu' => $menuDipilih->id]) }}"
                                            class="ml-1 font-semibold text-[#6E402E] hover:underline">
                                                Tambahkan sekarang
                                            </a>
                                        </td>
                                    </tr>

                                @else
                                    @foreach ($menuDipilih->recipes as $recipe)
                                        <tr class="hover:bg-[#F8F3ED] transition">

                                            {{-- Nama Bahan --}}
                                            <td class="px-4 py-3 font-semibold text-[#6E402E]">
                                                {{ $recipe->ingredient->nama_bahan }}
                                            </td>

                                            {{-- Takaran --}}
                                            <td class="px-4 py-3 text-[#6E402E]">
                                                {{ number_format((float) $recipe->jumlah_bahan, 2, ',', '.') }}
                                            </td>

                                            {{-- Satuan --}}
                                            <td class="px-4 py-3 text-[#8B7770]">
                                                {{ $recipe->ingredient->satuan_dasar }}
                                            </td>

                                            {{-- Harga Bahan --}}
                                            <td class="px-4 py-3 font-medium text-[#6E402E]">
                                                Rp{{ number_format(
                                                    (float) $recipe->jumlah_bahan *
                                                    (float) $recipe->ingredient->harga_satuan,
                                                    0, ',', '.'
                                                ) }}
                                            </td>

                                            {{-- Aksi --}}
                                            <td class="px-4 py-3">
                                                <div class="flex items-center gap-2">

                                                    <a href="{{ route('manager.tambah-resep', ['menu' => $menuDipilih->id]) }}"
                                                    class="font-semibold text-[#6E402E] hover:underline">
                                                        Edit
                                                    </a>

                                                    <form
                                                        action="{{ route('manager.resep.destroy', $recipe->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus bahan ini dari resep?')"
                                                    >
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                            class="font-semibold text-red-600 hover:text-red-800">
                                                            Hapus
                                                        </button>
                                                    </form>

                                                </div>
                                            </td>

                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </main>

    </div>
</body>
</html>