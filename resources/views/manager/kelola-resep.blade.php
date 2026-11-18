<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Resep | Kedai Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F3ED]">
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
</body>
</html>
