<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Resep | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @php
        $input = 'w-full rounded-lg border border-[#DEBBA5] px-3 py-2.5 text-xs outline-none focus:border-[#6E402E]';
    @endphp

    <div class="mx-auto mt-10 w-full max-w-5xl rounded-xl border border-[#DEBBA5] bg-white p-8 shadow-sm sm:p-10">
        <div class="mb-7 border-b border-[#DEBBA5]/50 pb-5">
            <h2 class="text-2xl font-bold text-[#6E402E]">{{ $menu ? 'Atur Resep: ' . $menu->nama_menu : 'Tambah Resep' }}</h2>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-xs text-red-700">
                <ul class="list-disc pl-4">
                    @foreach($errors->unique() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('manager.resep.store') }}">
            @csrf

            <div class="mb-5">
                <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Menu</label>
                @if($menu)
                    <input type="hidden" name="id_menu" value="{{ $menu->id }}">
                    <input type="text" value="{{ $menu->nama_menu }}" disabled class="{{ $input }} bg-gray-100">
                @else
                    <select name="id_menu" required class="{{ $input }}">
                        <option value="">Pilih Menu</option>
                        @foreach($menusTanpaResep as $m)
                            <option value="{{ $m->id }}" @selected((string) old('id_menu') === (string) $m->id)>{{ $m->nama_menu }}</option>
                        @endforeach
                    </select>
                    @if($menusTanpaResep->isEmpty())
                        <p class="mt-1 text-[11px] text-red-600">
                            Semua menu sudah punya resep. Untuk mengubahnya, pilih menu di halaman Kelola Resep lalu klik Tambah Komposisi.
                        </p>
                    @endif
                @endif
            </div>

            <div class="mb-2 grid grid-cols-12 gap-2 text-[11px] font-semibold text-[#6E402E]">
                <span class="col-span-6">Bahan</span>
                <span class="col-span-3">Takaran per porsi</span>
                <span class="col-span-3">Satuan</span>
            </div>

            <div id="barisBahan"></div>

            <button type="button" id="tambahBahan"
                    class="mb-5 rounded-lg border border-[#6E402E]/25 bg-white px-3.5 py-2 text-xs font-semibold text-[#6E402E] hover:bg-[#F3E9E1]">
                + Tambah Bahan
            </button>

            <p class="mb-5 rounded-lg bg-[#F3E9E1] px-3 py-2 text-[11px] text-[#6E402E]/70">
                Takaran dihitung untuk 1 porsi, dalam satuan dasar bahan (g, ml, atau pcs).
                Menyimpan akan menggantikan seluruh komposisi menu ini.
            </p>

            <div class="flex justify-end gap-2">
                <a href="{{ route('manager.kelola-resep', $menu ? ['menu' => $menu->id] : []) }}"
                    class="rounded-lg border border-[#DEBBA5] bg-[#F3E9E1] px-5 py-2.5 text-xs font-semibold text-[#6E402E] hover:bg-[#DEBBA5]">
                    Batal
                </a>
                <button type="submit" class="rounded-lg bg-[#6E402E] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#593323]">
                    Simpan Resep
                </button>
            </div>
        </form>
    </div>

    <script>
        const bahan      = @json($bahanOpsi);
        const barisAwal  = Object.values(@json(old('bahan', $barisAwal)));
        const wadah      = document.getElementById('barisBahan');
        const kelasInput = 'rounded-lg border border-[#DEBBA5] px-3 py-2.5 text-xs outline-none focus:border-[#6E402E]';
        let indeks = 0;

        function tambahBaris(idBahan = '', jumlah = '') {
            const i = indeks++;
            const baris = document.createElement('div');
            baris.className = 'mb-3 grid grid-cols-12 items-center gap-2';

            const pilih = document.createElement('select');
            pilih.name = `bahan[${i}][id_bahan]`;
            pilih.required = true;
            pilih.className = `col-span-6 ${kelasInput}`;
            pilih.add(new Option('Pilih Bahan', ''));
            bahan.forEach(b => {
                const o = new Option(b.nama, b.id);
                o.dataset.satuan = b.satuan;
                pilih.add(o);
            });
            pilih.value = idBahan;

            const isi = document.createElement('input');
            isi.type = 'number';
            isi.name = `bahan[${i}][jumlah]`;
            isi.step = 'any';
            isi.min = '0';
            isi.required = true;
            isi.placeholder = 'Takaran';
            isi.value = jumlah;
            isi.className = `col-span-3 ${kelasInput}`;

            const satuan = document.createElement('span');
            satuan.className = 'col-span-2 text-xs font-semibold text-[#6E402E]/70';

            const hapus = document.createElement('button');
            hapus.type = 'button';
            hapus.textContent = '×';
            hapus.className = 'col-span-1 rounded-lg border border-red-200 py-2 text-sm font-bold text-red-600 hover:bg-red-50';
            hapus.addEventListener('click', () => baris.remove());

            const perbaruiSatuan = () => {
                satuan.textContent = pilih.selectedOptions[0]?.dataset.satuan ?? '';
            };
            pilih.addEventListener('change', perbaruiSatuan);
            perbaruiSatuan();

            baris.append(pilih, isi, satuan, hapus);
            wadah.append(baris);
        }

        document.getElementById('tambahBahan').addEventListener('click', () => tambahBaris());

        if (barisAwal.length) {
            barisAwal.forEach(r => tambahBaris(r.id_bahan, r.jumlah));
        } else {
            tambahBaris();
        }
    </script>
</body>
</html>