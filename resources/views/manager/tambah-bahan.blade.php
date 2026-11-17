<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($ingredient) ? 'Ubah' : 'Tambah' }} Bahan | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @php
        $edit  = isset($ingredient);
        $input = 'w-full rounded-lg border border-[#DEBBA5] px-3 py-2.5 text-xs outline-none focus:border-[#6E402E]';
    @endphp

    <div class="mx-auto mt-10 w-full max-w-5xl rounded-xl border border-[#DEBBA5] bg-white p-8 shadow-sm sm:p-10">
        <div class="mb-7 border-b border-[#DEBBA5]/50 pb-5">
            <h2 class="text-2xl font-bold text-[#6E402E]">{{ $edit ? 'Ubah Bahan' : 'Tambah Bahan' }}</h2>
        </div>

        <form method="POST" action="{{ $edit ? route('manager.bahan.update', $ingredient) : route('manager.bahan.store') }}">
            @csrf
            @if($edit) @method('PUT') @endif

            <div class="mb-4">
                <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Nama Bahan</label>
                <input type="text" name="nama_bahan" required placeholder="Contoh: Tepung Terigu"
                        value="{{ old('nama_bahan', $ingredient->nama_bahan ?? '') }}" class="{{ $input }}">
                @error('nama_bahan') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Satuan</label>
                    <select name="satuan_dasar" required class="{{ $input }}">
                        <option value="">Pilih Satuan</option>
                        @foreach(['g' => 'g (gram)', 'ml' => 'ml (mililiter)', 'pcs' => 'pcs (buah)'] as $val => $label)
                            <option value="{{ $val }}" @selected(old('satuan_dasar', $ingredient->satuan_dasar ?? '') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('satuan_dasar') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">{{ $edit ? 'Stok Saat Ini' : 'Stok Awal' }}</label>
                    @if($edit)
                        <input type="text" value="{{ (float) $ingredient->stok }}" disabled class="{{ $input }} bg-gray-100">
                        <p class="mt-1 text-[10px] text-[#6E402E]/50">Stok berubah lewat Catat Stok Masuk dan pesanan.</p>
                    @else
                        <input type="number" name="stok" step="any" min="0" required placeholder="0"
                                value="{{ old('stok', 0) }}" class="{{ $input }}">
                        @error('stok') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                    @endif
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Stok Minimum</label>
                    <input type="number" name="stok_minimum" step="any" min="0" required placeholder="0"
                            value="{{ old('stok_minimum', isset($ingredient) ? (float) $ingredient->stok_minimum : 0) }}" class="{{ $input }}">
                    @error('stok_minimum') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mb-5">
                <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Harga Beli per Satuan</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-[#6E402E]/60">Rp</span>
                    <input type="number" name="harga_satuan" step="any" min="0" required placeholder="0"
                            value="{{ old('harga_satuan', isset($ingredient) ? (float) $ingredient->harga_satuan : '') }}"
                            class="w-full rounded-lg border border-[#DEBBA5] py-2.5 pl-10 pr-3 text-xs outline-none focus:border-[#6E402E]">
                </div>
                @error('harga_satuan') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('manager.kelola-bahan') }}" class="rounded-lg border border-[#DEBBA5] bg-[#F3E9E1] px-5 py-2.5 text-xs font-semibold text-[#6E402E] hover:bg-[#DEBBA5]">
                    Batal
                </a>
                <button type="submit" class="rounded-lg bg-[#6E402E] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#593323]">
                    Simpan Bahan
                </button>
            </div>
        </form>
    </div>
</body>
</html>