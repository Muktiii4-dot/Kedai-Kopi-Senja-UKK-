<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $recipe ? 'Ubah' : 'Tambah' }} Resep | Kedai Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8F3ED]">

    @php
        $input = 'w-full rounded-lg border border-[#DEBBA5] px-3 py-2.5 text-sm outline-none focus:border-[#6E402E] focus:ring-1 focus:ring-[#6E402E]/20';
    @endphp

    <main class="mx-auto mt-10 mb-10 w-full max-w-3xl rounded-xl border border-[#DEBBA5] bg-white p-6 shadow-sm sm:p-10">

        {{-- Header --}}
        <div class="mb-7 border-b border-[#DEBBA5]/50 pb-5">
            <h1 class="text-2xl font-bold text-[#6E402E]">
                {{ $recipe ? 'Ubah Resep' : 'Tambah Resep' }}
            </h1>

            <p class="mt-1 text-sm text-[#8B7770]">
                Pilih bahan yang diperlukan dan tentukan takaran untuk satu porsi.
            </p>
        </div>

        {{-- Error Validasi --}}
        @if($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="mb-1 font-semibold">Periksa kembali data berikut:</p>

                <ul class="list-disc pl-5">
                    @foreach($errors->unique() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            id="formResep"
            method="POST"
            action="{{ $recipe ? route('manager.resep.update', $recipe) : route('manager.resep.store') }}"
        >
            @csrf

            @if($recipe)
                @method('PUT')
            @endif

            {{-- Nama Resep --}}
            <div class="mb-6">
                <label for="nama_resep" class="mb-2 block text-sm font-semibold text-[#6E402E]">
                    Nama Resep
                </label>

                <input
                    id="nama_resep"
                    name="nama_resep"
                    type="text"
                    required
                    maxlength="100"
                    value="{{ old('nama_resep', $recipe->nama_resep ?? '') }}"
                    placeholder="Contoh: Mie Ayam"
                    class="{{ $input }}"
                >

                @error('nama_resep')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Pilihan Bahan --}}
            <div class="mb-6">

                <div class="mb-3 flex items-center justify-between gap-3">
                    <label class="text-sm font-semibold text-[#6E402E]">
                        Pilih Bahan
                    </label>

                    <span
                        id="jumlahTerpilih"
                        class="rounded-full bg-[#F3E9E1] px-3 py-1 text-xs font-semibold text-[#6E402E]"
                    >
                        0 bahan dipilih
                    </span>
                </div>

                @if($ingredients->isEmpty())

                    <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-600">
                        Belum ada bahan tersedia. Tambahkan bahan terlebih dahulu melalui halaman Kelola Bahan.
                    </div>

                @else

                    {{-- Daftar tombol bahan --}}
                    <div id="daftarBahan" class="flex flex-wrap gap-2">

                        @foreach($ingredients as $ingredient)
                            <button
                                type="button"
                                data-id="{{ $ingredient->id }}"
                                class="tombol-bahan rounded-lg border border-[#DEBBA5] bg-white px-4 py-2.5 text-sm font-medium text-[#6E402E] transition hover:bg-[#F3E9E1]"
                            >
                                {{ $ingredient->nama_bahan }}

                                <span class="ml-1 text-xs text-[#8B7770]">
                                    ({{ $ingredient->satuan_dasar }})
                                </span>
                            </button>
                        @endforeach

                    </div>

                    <p class="mt-3 text-xs text-[#8B7770]">
                        Klik bahan untuk memilih. Klik kembali bahan yang sudah dipilih untuk membatalkan pilihan.
                    </p>

                @endif

                @error('bahan')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Takaran Bahan --}}
            <div class="mb-6">

                <div class="mb-3">
                    <h2 class="text-sm font-semibold text-[#6E402E]">
                        Takaran Setiap Bahan
                    </h2>

                    <p class="mt-1 text-xs text-[#8B7770]">
                        Masukkan jumlah bahan untuk menghasilkan satu porsi menu.
                    </p>
                </div>

                <div id="takaranBahan" class="space-y-3">

                    <div
                        id="pesanKosong"
                        class="rounded-lg border border-dashed border-[#DEBBA5] bg-[#F8F3ED]/60 px-4 py-8 text-center"
                    >
                        <p class="text-sm font-medium text-[#8B7770]">
                            Belum ada bahan dipilih
                        </p>

                        <p class="mt-1 text-xs text-[#A18B80]">
                            Pilih bahan di atas untuk mengatur takarannya.
                        </p>
                    </div>

                </div>

            </div>

            {{-- Informasi HPP --}}
            <div class="mb-7 rounded-lg bg-[#F3E9E1] px-4 py-3">
                <p class="text-xs leading-relaxed text-[#6E402E]/80">
                    Takaran resep dihitung untuk satu porsi menu.
                    HPP akan dihitung secara otomatis berdasarkan takaran
                    dan harga satuan setiap bahan.
                </p>
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-2">

                <a
                    href="{{ route('manager.kelola-resep') }}"
                    class="rounded-lg border border-[#DEBBA5] bg-[#F3E9E1] px-5 py-2.5 text-sm font-semibold text-[#6E402E] transition hover:bg-[#DEBBA5]/50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    id="tombolSimpan"
                    class="rounded-lg bg-[#6E402E] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#593323] disabled:cursor-not-allowed disabled:opacity-50"
                >
                    Simpan Resep
                </button>

            </div>

        </form>

    </main>

    <script>
        // Data bahan dari database melalui ResepController
        const ingredients = @json($ingredientOptions);

        // Data lama jika validasi gagal
        const oldRows = @json(old('bahan', []));

        // Data bahan ketika halaman edit dibuka
        const existingIngredients = @json($selectedIngredients);

        const daftarBahan = document.getElementById('daftarBahan');
        const takaranBahan = document.getElementById('takaranBahan');
        const jumlahTerpilih = document.getElementById('jumlahTerpilih');
        const tombolSimpan = document.getElementById('tombolSimpan');

        // Menyimpan bahan yang dipilih beserta takarannya
        const selected = {};

        // Menentukan data awal
        if (Object.keys(oldRows).length > 0) {

            Object.values(oldRows).forEach(row => {
                if (row.id_bahan) {
                    selected[String(row.id_bahan)] = row.jumlah ?? '';
                }
            });

        } else {

            Object.entries(existingIngredients).forEach(([id, quantity]) => {
                selected[String(id)] = quantity;
            });

        }

        // Mengatur tampilan tombol bahan
        function updateTombolBahan() {

            document.querySelectorAll('.tombol-bahan').forEach(button => {

                const id = button.dataset.id;
                const isSelected = Object.prototype.hasOwnProperty.call(selected, id);

                button.setAttribute('aria-pressed', isSelected);

                if (isSelected) {

                    button.className =
                        'tombol-bahan rounded-lg border border-[#6E402E] bg-[#6E402E] px-4 py-2.5 text-sm font-semibold text-white transition';

                } else {

                    button.className =
                        'tombol-bahan rounded-lg border border-[#DEBBA5] bg-white px-4 py-2.5 text-sm font-medium text-[#6E402E] transition hover:bg-[#F3E9E1]';

                }

            });

        }

        // Membuat input takaran untuk setiap bahan terpilih
        function renderTakaran() {

            takaranBahan.replaceChildren();

            const selectedIds = Object.keys(selected);

            jumlahTerpilih.textContent = `${selectedIds.length} bahan dipilih`;

            if (selectedIds.length === 0) {

                const pesan = document.createElement('div');

                pesan.className =
                    'rounded-lg border border-dashed border-[#DEBBA5] bg-[#F8F3ED]/60 px-4 py-8 text-center';

                pesan.innerHTML = `
                    <p class="text-sm font-medium text-[#8B7770]">
                        Belum ada bahan dipilih
                    </p>
                    <p class="mt-1 text-xs text-[#A18B80]">
                        Pilih bahan di atas untuk mengatur takarannya.
                    </p>
                `;

                takaranBahan.appendChild(pesan);

                tombolSimpan.disabled = true;

                updateTombolBahan();

                return;
            }

            tombolSimpan.disabled = false;

            selectedIds.forEach(id => {

                const ingredient = ingredients.find(
                    item => String(item.id) === String(id)
                );

                if (!ingredient) return;

                const card = document.createElement('div');

                card.className =
                    'grid grid-cols-1 gap-3 rounded-lg border border-[#DEBBA5]/70 bg-[#F8F3ED]/50 p-4 sm:grid-cols-[1fr_180px] sm:items-center';

                // Informasi bahan
                const information = document.createElement('div');

                const name = document.createElement('p');

                name.className = 'text-sm font-semibold text-[#6E402E]';
                name.textContent = ingredient.name;

                const unit = document.createElement('p');

                unit.className = 'mt-1 text-xs text-[#8B7770]';
                unit.textContent = `Satuan dasar: ${ingredient.unit}`;

                information.append(name, unit);

                // Input takaran
                const inputWrapper = document.createElement('div');

                const input = document.createElement('input');

                input.type = 'number';
                input.name = `bahan[${id}][jumlah]`;
                input.value = selected[id] ?? '';
                input.min = '0.01';
                input.step = 'any';
                input.required = true;
                input.placeholder = 'Masukkan takaran';

                input.className =
                    'w-full rounded-lg border border-[#DEBBA5] bg-white px-3 py-2.5 text-sm text-[#6E402E] outline-none focus:border-[#6E402E]';

                // ID bahan untuk kebutuhan validasi controller
                const hiddenId = document.createElement('input');

                hiddenId.type = 'hidden';
                hiddenId.name = `bahan[${id}][id_bahan]`;
                hiddenId.value = id;

                // Memperbarui takaran saat pengguna mengetik
                input.addEventListener('input', function () {
                    selected[id] = this.value;
                });

                inputWrapper.append(input, hiddenId);

                card.append(information, inputWrapper);

                takaranBahan.appendChild(card);

            });

            updateTombolBahan();
        }

        // Klik tombol untuk memilih atau membatalkan bahan
        if (daftarBahan) {

            daftarBahan.addEventListener('click', function(event) {

                const button = event.target.closest('.tombol-bahan');

                if (!button) return;

                const id = button.dataset.id;

                if (Object.prototype.hasOwnProperty.call(selected, id)) {

                    delete selected[id];

                } else {

                    selected[id] = '';
                }

                renderTakaran();

            });

        }

        // Tampilkan kembali pilihan bahan ketika edit atau validasi gagal
        renderTakaran();

        // Validasi tambahan sebelum form dikirim
        document.getElementById('formResep').addEventListener('submit', function(event) {

            if (Object.keys(selected).length === 0) {

                event.preventDefault();

                alert('Pilih minimal satu bahan untuk membuat resep.');

                return;
            }

            const emptyQuantity = Object.values(selected).some(quantity => {
                return quantity === '' || Number(quantity) <= 0 || !Number.isFinite(Number(quantity));
            });

            if (emptyQuantity) {

                event.preventDefault();

                alert('Pastikan semua bahan sudah memiliki takaran yang valid.');

            }

        });

    </script>

</body>
</html>