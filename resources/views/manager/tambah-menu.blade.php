<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="mx-auto mt-10 w-full max-w-5xl rounded-xl border border-[#DEBBA5] bg-white p-8 shadow-sm sm:p-10">
        <div class="mb-7 border-b border-[#DEBBA5]/50 pb-5">
            <h2 class="text-2xl font-bold text-[#6E402E]">Tambah Menu</h2>
        </div>

        <form>
            <div class="mb-4">
                <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Nama Menu</label>
                <input type="text" placeholder="Contoh: Kopi Susu Gula Aren" 
                class="w-full rounded-lg border border-[#DEBBA5] px-3 py-2.5 text-xs outline-none focus:border-[#6E402E]">
            </div>

            <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Kategori</label>
                    <select class="w-full rounded-lg border border-[#DEBBA5] px-3 py-2.5 text-xs outline-none focus:border-[#6E402E]">
                        <option value="">Pilih Kategori</option>
                        <option value="">Kopi</option>
                        <option value="">NonKopi</option>
                        <option value="">Makanan</option>
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">harga</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-[#6E402E]/60">Rp</span>
                        <input type="number" placeholder="0"
                        class="w-full rounded-lg border border-[#DEBBA5] py-2.5 pl-10 pr-3 text-xs outline-none focus:border-[#6E402E]">
                    </div>
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Status</label>
                <select class="w-full rounded-lg border border-[#DEBBA5] px-3 py-2.5 text-xs outline-none focus:border-[#6E402E]">
                    <option value="">Pilih Status</option>
                    <option value="">Aktif</option>
                    <option value="">NonAktif</option>
                </select>
            </div>

            <div class="mb-5">
                <label class="mb-1.5 block text-xs font-semibold text-[#6E402E]">Resep</label>
                <select class="w-full rounded-lg border border-[#DEBBA5] px-3 py-2.5 text-xs outline-none focus:border-[#6E402E]">
                    <option value="">Pilih Resep</option>
                </select>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('manager.kelola-menu') }}" class="rounded-lg border border-[#DEBBA5] bg-[#F3E9E1]  px-5 py-2.5 text-xs font-semibold text-[#6E402E] hover:bg-[#DEBBA5]">
                    Batal
                </a>

                <button type="button" class="rounded-lg bg-[#6E402E] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#593323]">
                    Simpan Menu
                </button>
            </div>
        </form>
    </div>
</body>
</html>