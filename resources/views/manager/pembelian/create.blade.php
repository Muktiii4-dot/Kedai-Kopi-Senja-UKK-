
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pembelian - Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8F3ED] text-[#3B2A22]">

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">

    <!-- Header -->
    <div>
        <p class="text-sm font-medium text-[#A17C66]">
            Manajemen Persediaan
        </p>

        <h1 class="mt-1 text-3xl font-bold">
            Tambah Pembelian
        </h1>

        <p class="mt-2 text-sm text-[#80685A]">
            Masukkan data pembelian bahan baku.
        </p>
    </div>

    <div class="mt-5">
        <a href="{{ route('manager.pembelian.index') }}"
            class="text-sm font-semibold text-[#6E402E] hover:text-[#A17C66]">
            ← Kembali ke daftar pembelian
        </a>
    </div>

    <!-- Error -->
    @if($errors->any())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p class="mb-2 font-semibold">
                Terdapat kesalahan:
            </p>

            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('manager.pembelian.store') }}" method="POST" id="purchaseForm">

        @csrf

        <!-- General information -->
        <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-black/5">

            <h2 class="text-lg font-bold">
                Informasi Pembelian
            </h2>

            <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">

                <div>
                    <label for="tanggal_pembelian" class="mb-2 block text-sm font-semibold">
                        Tanggal Pembelian
                    </label>

                    <input type="date"
                            id="tanggal_pembelian"
                            name="tanggal_pembelian"
                            value="{{ old('tanggal_pembelian', date('Y-m-d')) }}"
                            required
                            class="w-full rounded-xl border border-[#E5D8CE] px-4 py-3 outline-none transition focus:border-[#6E402E] focus:ring-2 focus:ring-[#6E402E]/10">
                </div>

                <div>
                    <label for="supplier_nama" class="mb-2 block text-sm font-semibold">
                        Nama Supplier
                    </label>

                    <input type="text"
                            id="supplier_nama"
                            name="supplier_nama"
                            value="{{ old('supplier_nama') }}"
                            placeholder="Contoh: Toko Bahan Makanan"
                            class="w-full rounded-xl border border-[#E5D8CE] px-4 py-3 outline-none transition focus:border-[#6E402E] focus:ring-2 focus:ring-[#6E402E]/10">
                </div>

            </div>

            <div class="mt-5">
                <label for="catatan" class="mb-2 block text-sm font-semibold">
                    Catatan
                </label>

                <textarea id="catatan"
                        name="catatan"
                        rows="3"
                        placeholder="Catatan pembelian (opsional)"
                        class="w-full rounded-xl border border-[#E5D8CE] px-4 py-3 outline-none transition focus:border-[#6E402E] focus:ring-2 focus:ring-[#6E402E]/10">{{ old('catatan') }}</textarea>
            </div>

        </div>

        <!-- Ingredient list -->
        <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-black/5">

            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

                <div>
                    <h2 class="text-lg font-bold">
                        Detail Bahan
                    </h2>

                    <p class="mt-1 text-sm text-[#80685A]">
                        Pilih bahan, jumlah pembelian, satuan dan harga.
                    </p>
                </div>

            </div>

            <div id="itemsContainer" class="mt-5 space-y-4">
            </div>

            <button type="button"
                    id="addItem"
                    class="mt-5 inline-flex items-center gap-2 rounded-xl border border-[#6E402E] px-4 py-3 font-semibold text-[#6E402E] transition hover:bg-[#F8F3ED]">
                + Tambah Bahan
            </button>

            <!-- Total -->
            <div class="mt-6 rounded-xl bg-[#F8F3ED] p-5">

                <p class="text-sm text-[#80685A]">
                    Total Pembelian
                </p>

                <h2 class="mt-1 text-2xl font-bold text-[#6E402E]">
                    Rp<span id="totalDisplay">0</span>
                </h2>

            </div>

        </div>

        <!-- Actions -->
        <div class="mt-6 flex flex-wrap gap-3">

            <button type="submit"
                    class="rounded-xl bg-[#6E402E] px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-[#543122]">
                Simpan Pembelian
            </button>

            <a href="{{ route('manager.pembelian.index') }}"
                class="rounded-xl bg-[#E8D9CC] px-5 py-3 font-semibold text-[#6E402E] transition hover:bg-[#DCC8B7]">
                Batal
            </a>

        </div>

    </form>

</div>

<script>
    const ingredients = @json($ingredients);

    const container = document.getElementById('itemsContainer');
    const totalDisplay = document.getElementById('totalDisplay');

    let rowIndex = 0;

    function formatRupiah(value) {
        return Number(value || 0).toLocaleString('id-ID');
    }

    function getUnits(baseUnit) {
        const base = String(baseUnit || '').trim().toLowerCase();

        let units = [baseUnit];

        if (base === 'g' || base === 'gram') {
            units = [baseUnit, 'kg'];
        }

        if (base === 'ml') {
            units = ['ml', 'l', 'liter'];
        }

        return [...new Set(units)];
    }

    function createRow() {

        const row = document.createElement('div');

        row.className = 'item-row rounded-2xl border border-[#E8D9CC] bg-[#FCFAF8] p-4';

        const options = ingredients.map(ingredient => `
            <option value="${ingredient.id}"
                    data-unit="${ingredient.satuan_dasar}">
                ${ingredient.nama_bahan} (${ingredient.satuan_dasar})
            </option>
        `).join('');

        row.innerHTML = `
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-5">

                <div class="xl:col-span-2">
                    <label class="mb-2 block text-sm font-semibold">
                        Bahan
                    </label>

                    <select name="items[${rowIndex}][id_bahan]"
                            class="ingredient w-full rounded-xl border border-[#E5D8CE] bg-white px-3 py-3 outline-none focus:border-[#6E402E]"
                            required>

                        <option value="">Pilih bahan</option>
                        ${options}

                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">
                        Jumlah
                    </label>

                    <input type="number"
                            name="items[${rowIndex}][jumlah]"
                            class="quantity w-full rounded-xl border border-[#E5D8CE] px-3 py-3 outline-none focus:border-[#6E402E]"
                            min="0.001"
                            step="0.001"
                            required>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">
                        Satuan
                    </label>

                    <select name="items[${rowIndex}][satuan_pembelian]"
                            class="unit w-full rounded-xl border border-[#E5D8CE] bg-white px-3 py-3 outline-none focus:border-[#6E402E]"
                            required>

                        <option value="">Pilih satuan</option>

                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">
                        Harga / satuan
                    </label>

                    <input type="number"
                            name="items[${rowIndex}][harga]"
                            class="price w-full rounded-xl border border-[#E5D8CE] px-3 py-3 outline-none focus:border-[#6E402E]"
                            min="0"
                            step="0.01"
                            required>
                </div>

            </div>

            <div class="mt-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

                <div>
                    <p class="text-sm text-[#80685A]">
                        Subtotal
                    </p>

                    <p class="subtotal text-lg font-bold text-[#6E402E]">
                        Rp0
                    </p>
                </div>

                <button type="button"
                        class="remove rounded-xl bg-red-50 px-4 py-2.5 font-semibold text-red-700 transition hover:bg-red-100">
                    Hapus Bahan
                </button>

            </div>
        `;

        container.appendChild(row);

        const ingredientSelect = row.querySelector('.ingredient');
        const unitSelect = row.querySelector('.unit');
        const quantity = row.querySelector('.quantity');
        const price = row.querySelector('.price');

        ingredientSelect.addEventListener('change', function() {

            const selected = this.options[this.selectedIndex];

            const baseUnit = selected.dataset.unit;

            if (!baseUnit) {
                unitSelect.innerHTML = '';
                calculate();
                return;
            }

            const units = getUnits(baseUnit);

            unitSelect.innerHTML = units.map(unit => `
                <option value="${unit}">
                    ${unit}
                </option>
            `).join('');

            calculate();
        });

        quantity.addEventListener('input', calculate);
        price.addEventListener('input', calculate);

        row.querySelector('.remove').addEventListener('click', function() {
            row.remove();
            calculate();
        });

        rowIndex++;

        calculate();
    }

    function calculate() {

        let total = 0;

        document.querySelectorAll('.item-row').forEach(row => {

            const quantity = parseFloat(
                row.querySelector('.quantity').value
            ) || 0;

            const price = parseFloat(
                row.querySelector('.price').value
            ) || 0;

            const subtotal = quantity * price;

            row.querySelector('.subtotal').textContent =
                'Rp' + formatRupiah(subtotal);

            total += subtotal;
        });

        totalDisplay.textContent = formatRupiah(total);
    }

    document.getElementById('addItem')
        .addEventListener('click', createRow);

    createRow();
</script>

</body>
</html>
