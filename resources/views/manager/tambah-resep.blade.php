<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $recipe ? 'Ubah' : 'Tambah' }} Resep | Kedai Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F3ED]">
    @php
        $input = 'w-full rounded-lg border border-[#DEBBA5] px-3 py-2.5 text-xs outline-none focus:border-[#6E402E]';
    @endphp

    <main class="mx-auto mt-10 w-full max-w-3xl rounded-xl border border-[#DEBBA5] bg-white p-8 shadow-sm sm:p-10">
        <div class="mb-7 border-b border-[#DEBBA5]/50 pb-5">
            <h1 class="text-2xl font-bold text-[#6E402E]">{{ $recipe ? 'Ubah Resep' : 'Tambah Resep' }}</h1>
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

        <form method="POST" action="{{ $recipe ? route('manager.resep.update', $recipe) : route('manager.resep.store') }}">
            @csrf
            @if($recipe) @method('PUT') @endif

            <div class="mb-5">
                <label for="nama_resep" class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Nama Resep</label>
                <input id="nama_resep" name="nama_resep" required maxlength="100" value="{{ old('nama_resep', $recipe->nama_resep ?? '') }}" class="{{ $input }}">
                @error('nama_resep') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="mb-5">
                <label for="pilihBahan" class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Bahan (bisa memilih beberapa)</label>
                <select id="pilihBahan" multiple size="7" class="{{ $input }}" {{ $ingredients->isEmpty() ? 'disabled' : '' }}>
                    @foreach($ingredients as $ingredient)
                        <option value="{{ $ingredient->id }}">{{ $ingredient->nama_bahan }} ({{ $ingredient->satuan_dasar }})</option>
                    @endforeach
                </select>
                <p class="mt-1 text-[11px] text-[#8B7770]">Pilih beberapa bahan dengan Ctrl+klik (Windows), lalu isi takaran untuk setiap bahan.</p>
                @if($ingredients->isEmpty())
                    <p class="mt-1 text-[11px] text-red-600">Tambahkan bahan terlebih dahulu sebelum membuat resep.</p>
                @endif
                @error('bahan') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
            </div>

            <div id="takaranBahan" class="mb-5 space-y-3"></div>
            <div class="mb-5 rounded-lg bg-[#F3E9E1] px-3 py-2 text-[11px] text-[#6E402E]/70">
                Takaran resep dihitung untuk satu porsi menu. HPP akan dihitung dari takaran dan harga satuan bahan.
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('manager.kelola-resep') }}" class="rounded-lg border border-[#DEBBA5] bg-[#F3E9E1] px-5 py-2.5 text-xs font-semibold text-[#6E402E]">Batal</a>
                <button type="submit" class="rounded-lg bg-[#6E402E] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#593323]">
                    Simpan Resep
                </button>
            </div>
        </form>
    </main>

    <script>
        const pilihanBahan = document.getElementById('pilihBahan');
        const takaranBahan = document.getElementById('takaranBahan');
        const ingredients = @json($ingredientOptions);
        const oldRows = @json(old('bahan', []));
        const selected = Object.keys(oldRows).length
            ? Object.values(oldRows).reduce((rows, row) => {
                rows[row.id_bahan] = row.jumlah;
                return rows;
            }, {})
            : @json($selectedIngredients);

        function renderTakaran() {
            const quantities = {};
            takaranBahan.querySelectorAll('input[type="number"]').forEach(input => {
                quantities[input.dataset.ingredientId] = input.value;
            });

            takaranBahan.replaceChildren();
            Array.from(pilihanBahan.selectedOptions).forEach(option => {
                const ingredient = ingredients.find(item => String(item.id) === option.value);
                const row = document.createElement('label');
                row.className = 'grid grid-cols-2 items-center gap-3 text-xs font-semibold text-[#6E402E]';
                row.textContent = `${ingredient.name} (${ingredient.unit})`;

                const quantity = document.createElement('input');
                quantity.type = 'number';
                quantity.name = `bahan[${ingredient.id}][jumlah]`;
                quantity.dataset.ingredientId = ingredient.id;
                quantity.step = 'any';
                quantity.min = '0.01';
                quantity.required = true;
                quantity.placeholder = 'Takaran per porsi';
                quantity.value = quantities[ingredient.id] ?? selected[ingredient.id] ?? '';
                quantity.className = 'rounded-lg border border-[#DEBBA5] px-3 py-2.5 text-xs outline-none focus:border-[#6E402E]';

                const id = document.createElement('input');
                id.type = 'hidden';
                id.name = `bahan[${ingredient.id}][id_bahan]`;
                id.value = ingredient.id;
                row.append(quantity, id);
                takaranBahan.append(row);
            });
        }

        Object.keys(selected).forEach(id => {
            const option = Array.from(pilihanBahan.options).find(item => item.value === String(id));
            if (option) option.selected = true;
        });
        pilihanBahan.addEventListener('change', renderTakaran);
        renderTakaran();
    </script>
</body>
</html>
