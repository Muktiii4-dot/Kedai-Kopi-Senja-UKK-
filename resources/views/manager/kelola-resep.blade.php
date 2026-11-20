
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Resep | Kedai Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white">
    <div class="flex h-screen w-full overflow-hidden">
        <aside class="w-64 shrink-0 bg-[#F3E9E1] border-r border-[#DEBBA5]/70 rounded-r-2xl flex flex-col justify-between z-10">
            <div>
                <div class="p-5 border-b border-[#DEBBA5]/60 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-[#DEBBA5]/50 border border-[#6E402E]/20 flex items-center justify-center shrink-0">
                        <img src="" alt="">
                    </div>

                    <span class="font-semibold text-base tracking-tight text-[#6E402E]">
                        Kedai Kopi Senja
                    </span>
                </div>

                <nav class="p-3 space-y-1.5 mt-1">

                    <a href="{{ route('manager.laporan') }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-[#6E402E]/80 hover:bg-[#DEBBA5]/40 hover:text-[#6E402E] font-medium text-sm transition">
                        <span>Laporan</span>
                    </a>

                    <a href="{{ route('manager.kelola-bahan') }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-[#6E402E]/80 hover:bg-[#DEBBA5]/40 hover:text-[#6E402E] font-medium text-sm transition">
                        <span>Kelola Bahan</span>
                    </a>

                    <a href="{{ route('manager.kelola-menu') }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-[#6E402E]/80 hover:bg-[#DEBBA5]/40 hover:text-[#6E402E] font-medium text-sm transition">
                        <span>Kelola Menu</span>
                    </a>

                    <a href="{{ route('manager.kelola-resep') }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg bg-[#6E402E] text-[#F8F3ED] font-medium text-sm shadow-sm">
                        <span>Kelola Resep</span>
                    </a>

                    <a href="{{ route('manager.pengaturan') }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-[#6E402E]/80 hover:bg-[#DEBBA5]/40 hover:text-[#6E402E] font-medium text-sm transition">
                        <span>Pengaturan</span>
                    </a>

                </nav>
            </div>

            <div class="p-4 border-t border-[#DEBBA5]/60 flex items-center justify-between gap-2">

                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-[#F8F3ED] border border-[#DEBBA5] flex items-center justify-center shrink-0 text-xs font-bold text-[#6E402E]">
                        {{ substr(auth()->user()->name ?? 'M', 0, 1) }}
                    </div>

                    <div class="truncate">
                        <p class="text-xs font-semibold text-[#6E402E] truncate">
                            {{ auth()->user()->name ?? 'Nama Manager' }}
                        </p>

                        <p class="text-[11px] text-[#6E402E]/65 truncate">
                            {{ auth()->user()->email ?? 'manager@email.com' }}
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        title="Keluar"
                        class="p-2 rounded-lg bg-[#F8F3ED] border border-[#DEBBA5] hover:bg-[#DEBBA5]/40 text-[#6E402E] transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>

            </div>
        </aside>

        <main class="flex-1 min-w-0 h-screen overflow-y-auto bg-white p-6 sm:p-7">
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-xl font-bold text-[#6E402E]">
                        Kelola Resep
                    </h1>

                    <p class="mt-1 text-xs text-[#8B7770]">
                        Kelola komposisi bahan dan resep untuk setiap menu.
                    </p>
                </div>

                <a href="{{ route('manager.tambah-resep') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#6E402E] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#543020] transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/>
                    </svg>
                    Tambah Resep
                </a>
            </div>

            @if(session('success'))
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <div class="rounded-xl border border-[#DEBBA5]/80 bg-white p-3 shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] text-left">
                        <thead class="bg-[#6E402E]/10">
                            <tr class="text-[10px] font-semibold text-[#6E402E]/75">
                                <th class="px-4 py-3">
                                    Nama Resep
                                </th>

                                <th class="px-4 py-3">
                                    Bahan
                                </th>

                                <th class="px-4 py-3">
                                    HPP / Porsi
                                </th>

                                <th class="px-4 py-3">
                                    Dipakai Menu
                                </th>

                                <th class="px-4 py-3 text-center">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#DEBBA5]/40">
                            @forelse($recipes as $recipe)
                                <tr class="hover:bg-[#F8F3ED]/60 transition align-top">
                                    <td class="px-4 py-4">
                                        <span class="font-semibold text-sm text-[#6E402E]">
                                            {{ $recipe->nama_resep }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-4 text-xs text-[#6E402E]">
                                        @foreach($recipe->ingredients as $ingredient)
                                            <div class="mb-1 last:mb-0">
                                                <span class="font-medium">
                                                    {{ $ingredient->nama_bahan }}
                                                </span>

                                                <span class="text-[#8B7770]">
                                                    — {{ number_format((float) $ingredient->pivot->jumlah_bahan, 2, ',', '.') }}
                                                    {{ $ingredient->satuan_dasar }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </td>

                                    <td class="px-4 py-4">
                                        <span class="text-sm font-medium text-[#6E402E]">
                                            Rp{{ number_format($recipe->hpp(), 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-4 text-xs text-[#6E402E]">
                                        @if($recipe->menus->isEmpty())
                                            <span class="text-[#8B7770] italic">
                                                Belum digunakan
                                            </span>
                                        @else
                                            <div class="flex flex-wrap gap-1.5">
                                                @foreach($recipe->menus as $menu)
                                                    <span class="inline-flex rounded-full bg-[#DEBBA5]/35 px-2.5 py-1 text-[10px] font-medium text-[#6E402E]">
                                                        {{ $menu->nama_menu }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('manager.resep.edit', $recipe) }}"
                                                class="inline-flex items-center gap-1 rounded-lg bg-[#6E402E] px-3 py-2 text-xs font-medium text-white hover:bg-[#543020] transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.5a2.12 2.12 0 013 3L8 18l-4 1 1-4Z"/>
                                                </svg>
                                                Edit
                                            </a>

                                            <form method="POST"
                                                action="{{ route('manager.resep.destroy', $recipe) }}"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus resep ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1 rounded-lg border border-red-300 bg-red-50 px-3 py-2 text-xs font-medium text-red-600 hover:bg-red-100 transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 6V4h8v2"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m19 6-1 14H6L5 6"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 11v6"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 11v6"/>
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty

                                <tr>
                                    <td colspan="5" class="px-4 py-10 text-center">
                                        <p class="text-sm font-medium text-[#6E402E]">
                                            Belum ada resep.
                                        </p>

                                        <p class="mt-1 text-xs text-[#8B7770]">
                                            Silakan tambahkan resep.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>