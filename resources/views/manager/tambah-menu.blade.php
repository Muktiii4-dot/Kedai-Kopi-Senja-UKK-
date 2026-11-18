<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($menu) ? 'Ubah' : 'Tambah' }} Menu | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @php
        $edit  = isset($menu);
        $input = 'w-full rounded-lg border border-[#DEBBA5] px-3 py-2.5 text-xs outline-none focus:border-[#6E402E]';
    @endphp

    <div class="mx-auto mt-10 w-full max-w-3xl rounded-xl border border-[#DEBBA5] bg-white p-8 shadow-sm sm:p-10">
        <div class="mb-7 border-b border-[#DEBBA5]/50 pb-5">
            <h2 class="text-2xl font-bold text-[#6E402E]">{{ $edit ? 'Ubah Menu' : 'Tambah Menu' }}</h2>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-xs text-red-700">
                <ul class="list-disc pl-4">
                    @foreach($errors->unique() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $edit ? route('manager.menu.update', $menu) : route('manager.menu.store') }}">
            @csrf
            @if($edit) @method('PUT') @endif

            <div class="mb-4">
                <label for="id_resep" class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Pilih Resep</label>
                <select id="id_resep" name="id_resep" required class="{{ $input }}">
                    <option value="">Pilih Resep</option>
                    @foreach($recipes as $recipe)
                        <option value="{{ $recipe->id }}" @selected((string) old('id_resep', $menu->id_resep ?? '') === (string) $recipe->id)>
                            {{ $recipe->nama_resep }}
                        </option>
                    @endforeach
                </select>
                @if($recipes->isEmpty())
                    <p class="mt-1 text-[11px] text-red-600">Buat resep terlebih dahulu sebelum menambahkan menu.</p>
                @endif
                @error('id_resep') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Nama Menu</label>
                <input type="text" name="nama_menu" required placeholder="Contoh: Kopi Susu Gula Aren"
                        value="{{ old('nama_menu', $menu->nama_menu ?? '') }}" class="{{ $input }}">
                @error('nama_menu') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Kategori</label>
                    <select name="id_kategori" required class="{{ $input }}">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected((string) old('id_kategori', $menu->id_kategori ?? '') === (string) $c->id)>{{ $c->nama_kategori }}</option>
                        @endforeach
                    </select>
                    @if($categories->isEmpty())
                        <p class="mt-1 text-[11px] text-red-600">Belum ada kategori. Jalankan seeder kategori terlebih dahulu.</p>
                    @endif
                    @error('id_kategori') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Harga Jual</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-[#6E402E]/60">Rp</span>
                        <input id="hargaJual" type="number" name="harga" step="any" min="0.01" required placeholder="0"
                                value="{{ old('harga', $edit ? (float) $menu->harga : '') }}"
                                class="w-full rounded-lg border border-[#DEBBA5] py-2.5 pl-10 pr-3 text-xs outline-none focus:border-[#6E402E]">
                    </div>
                    @error('harga') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mb-4 grid grid-cols-1 gap-3 rounded-lg bg-[#F3E9E1] p-4 text-xs sm:grid-cols-3">
                <div><span class="block text-[#8B7770]">HPP per porsi</span><strong id="hppPreview" class="mt-1 block text-[#6E402E]">Rp0</strong></div>
                <div><span class="block text-[#8B7770]">Margin</span><strong id="marginPreview" class="mt-1 block text-[#6E402E]">Rp0</strong></div>
                <div><span class="block text-[#8B7770]">Margin (%)</span><strong id="persenMarginPreview" class="mt-1 block text-[#6E402E]">0%</strong></div>
            </div>

            @if($edit)
                <p class="mb-4 text-xs text-[#6E402E]">
                    Status saat ini:
                    <strong>{{ $menu->tersedia ? 'Aktif' : 'Nonaktif' }}</strong>.
                    Ubah status melalui aksi pada halaman Kelola Menu.
                </p>
            @else
                <p class="mb-4 text-xs text-[#6E402E]">Menu baru akan otomatis berstatus aktif. Status dapat diubah dari aksi pada halaman Kelola Menu.</p>
            @endif

            <div class="mb-4">
                <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Deskripsi (opsional)</label>
                <textarea name="deskripsi" rows="3" maxlength="500" placeholder="Deskripsi singkat menu"
                            class="{{ $input }}">{{ old('deskripsi', $menu->deskripsi ?? '') }}</textarea>
                @error('deskripsi') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('manager.kelola-menu') }}" class="rounded-lg border border-[#DEBBA5] bg-[#F3E9E1] px-5 py-2.5 text-xs font-semibold text-[#6E402E] hover:bg-[#DEBBA5]">
                    Batal
                </a>
                <button type="submit" class="rounded-lg bg-[#6E402E] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#593323]">
                    Simpan Menu
                </button>
            </div>
        </form>
    </div>
    <script>
        const resep = @json($recipeOptions);
        const pilihResep = document.getElementById('id_resep');
        const hargaJual = document.getElementById('hargaJual');
        const formatRupiah = value => `Rp${new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(value)}`;

        function hitungMargin() {
            const pilihan = resep.find(item => String(item.id) === pilihResep.value);
            const hpp = pilihan ? Number(pilihan.hpp) : 0;
            const harga = Number(hargaJual.value) || 0;
            const margin = harga - hpp;

            document.getElementById('hppPreview').textContent = formatRupiah(hpp);
            document.getElementById('marginPreview').textContent = formatRupiah(margin);
            document.getElementById('persenMarginPreview').textContent = `${harga > 0 ? (margin / harga * 100).toFixed(1) : '0'}%`;
        }

        pilihResep.addEventListener('change', hitungMargin);
        hargaJual.addEventListener('input', hitungMargin);
        hitungMargin();
    </script>
</body>
</html>