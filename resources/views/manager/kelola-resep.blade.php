<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Resep | Kedai Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F3ED]">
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

    <main class="mx-auto max-w-6xl p-6 sm:p-8">
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#6E402E]">Kelola Resep</h1>
                <p class="mt-1 text-sm text-[#8B7770]">Satu resep dapat digunakan oleh beberapa menu.</p>
            </div>
            <a href="{{ route('manager.tambah-resep') }}" class="rounded-lg bg-[#6E402E] px-4 py-2.5 text-sm font-semibold text-white">+ Tambah Resep</a>
        </div>

        @foreach(['success' => 'green', 'error' => 'red'] as $type => $color)
            @if(session($type))
                <div class="mb-4 rounded-lg border border-{{ $color }}-200 bg-{{ $color }}-50 px-4 py-3 text-sm text-{{ $color }}-700">{{ session($type) }}</div>
            @endif
        @endforeach

        <div class="overflow-x-auto rounded-xl border border-[#DEBBA5]/80 bg-white shadow-sm">
            <table class="w-full min-w-[750px] text-left text-sm">
                <thead class="bg-[#DEBBA5]/45 text-xs font-bold text-[#6E402E]">
                    <tr>
                        <th class="px-5 py-4">Nama Resep</th>
                        <th class="px-5 py-4">Bahan</th>
                        <th class="px-5 py-4">HPP / Porsi</th>
                        <th class="px-5 py-4">Dipakai Menu</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DEBBA5]/50">
                    @forelse($recipes as $recipe)
                        <tr class="align-top">
                            <td class="px-5 py-4 font-semibold text-[#6E402E]">{{ $recipe->nama_resep }}</td>
                            <td class="px-5 py-4 text-[#6E402E]">
                                @foreach($recipe->ingredients as $ingredient)
                                    <div>{{ $ingredient->nama_bahan }} — {{ number_format((float) $ingredient->pivot->jumlah_bahan, 2, ',', '.') }} {{ $ingredient->satuan_dasar }}</div>
                                @endforeach
                            </td>
                            <td class="px-5 py-4 font-medium text-[#6E402E]">Rp{{ number_format($recipe->hpp(), 0, ',', '.') }}</td>
                            <td class="px-5 py-4 text-[#6E402E]">
                                @if($recipe->menus->isEmpty())
                                    <span class="text-[#8B7770]">Belum digunakan</span>
                                @else
                                    {{ $recipe->menus->pluck('nama_menu')->join(', ') }}
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-center gap-3">
                                    <a href="{{ route('manager.resep.edit', $recipe) }}" class="font-semibold text-[#6E402E] hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('manager.resep.destroy', $recipe) }}" onsubmit="return confirm('Hapus resep ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="font-semibold text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-[#8B7770]">Belum ada resep.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
    </div>
</body>
</html>
