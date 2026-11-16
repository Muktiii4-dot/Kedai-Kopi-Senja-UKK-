<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Bahan | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="mx-auto mt-10 w-full max-w-5xl rounded-xl border border-[#DEBBA5] bg-white p-8 shadow-sm sm:p-10">
        <div class="mb-7 border-b border-[#DEBBA5]/50 pb-5">
            <h2 class="text-2xl font-bold text-[#6E402E]">Tambah Bahan</h2>
        </div>

        <form>
            <div class="mb-4">
                <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Nama Bahan</label>
                <input type="text" placeholder="Contoh: Tepung Terigu" 
                class="w-full rounded-lg border border-[#DEBBA5] px-3 py-2.5 text-xs outline-none focus:border-[#6E402E]">
            </div>

            <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Satuan</label>
                    <select class="w-full rounded-lg border border-[#DEBBA5] px-3 py-2.5 text-xs outline-none focus:border-[#6E402E]">
                        <option value="">Pilih Satuan</option>
                        <option value="">gr</option>
                        <option value="">ml</option>
                        <option value="">pcs</option>
                    </select>
                </div>
            </div>

            <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Stok Awal</label>
                    <input type="number" placeholder="0"
                    class="w-full rounded-lg border border-[#DEBBA5] px-3 py-2.5 text-xs outline-none focus:border-[#6E402E]">
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Stok Minimum</label>
                    <input type="number" placeholder="0"
                    class="w-full rounded-lg border border-[#DEBBA5] px-3 py-2.5 text-xs outline-none focus:border-[#6E402E]">
                </div>
            </div>

            <div class="mb-5">
                <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Harga Beli per Satuan</label>

                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-[#6E402E]/60">Rp</span>
                    <input type="number" placeholder="0"
                    class="w-full rounded-lg border border-[#DEBBA5] py-2.5 pl-10 pr-3 text-xs outline-none focus:border-[#6E402E]">
                </div>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('manager.kelola-bahan') }}" class="rounded-lg border border-[#DEBBA5] bg-[#F3E9E1]  px-5 py-2.5 text-xs font-semibold text-[#6E402E] hover:bg-[#DEBBA5]">
                    Batal
                </a>

                <button type="button" class="rounded-lg bg-[#6E402E] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#593323]">
                    Simpan Bahan
                </button>
            </div>
        </form>
    </div>
</body>
</html>