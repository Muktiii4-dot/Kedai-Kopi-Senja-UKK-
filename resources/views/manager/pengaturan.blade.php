<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="flex h-screen w-full overflow-hidden">

    <x-sidebar-manager />

    <main class="flex min-h-screen min-w-0 flex-1 flex-col px-7 py-6 lg:px-9">
        <header class="mb-5">
            <div>
                <h1 class="text-xl font-bold tracking-tight">Kelola Bahan</h1>
            </div>
        </header>

        <section class="min-h-[500px] rounded-xl border border-[#DEBBA5]/80 bg-white p-5 sm:p-6">
            <div class="mb-5">
                <h2 class="text-sm font-bold text-[#6E402E]">Ubah Password</h2>
            </div>

            <form>
                <div class="mb-4">
                    <label for="passwordSekarang" class="mb-1.5 block text-[10px] font-semibold text-[#6E402E]">Password Sekarang</label>

                    <div class="flex overflow-hidden rounded-lg border border-[#DEBBA5] bg-white focus-within:border-[#6E402E]">
                        <input type="password" id="passwordSekarang" placeholder="Masukkan password Sekarang"
                        class="min-w-0 flex-1 px-3 py-2.5 text-[10px] text-[#6E402E] outline-none placeholder:text-[#8B7770]/60">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="passwordBaru" class="mb-1.5 block text-[10px] font-semibold text-[#6E402E]">
                        Password baru
                    </label>

                    <div class="flex overflow-hidden rounded-lg border border-[#DEBBA5] bg-white focus-within:border-[#6E402E]">
                        <input type="password" id="passwordBaru" placeholder="Masukkan password baru"
                            class="min-w-0 flex-1 px-3 py-2.5 text-[10px] text-[#6E402E] outline-none placeholder:text-[#8B7770]/60">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="konfirmasiPassword" class="mb-1.5 block text-[10px] font-semibold text-[#6E402E]">
                        Konfirmasi password baru
                    </label>

                    <div class="flex overflow-hidden rounded-lg border border-[#DEBBA5] bg-white focus-within:border-[#6E402E]">
                        <input type="password" id="konfirmasiPassword" placeholder="Ulangi password baru"
                        class="min-w-0 flex-1 px-3 py-2.5 text-[10px] text-[#6E402E] outline-none placeholder:text-[#8B7770]/60">
                    </div>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="reset"
                    class="rounded-lg border border-[#DEBBA5] bg-[#F3E9E1] px-4 py-2.5 text-[10px] font-semibold text-[#6E402E] transition hover:bg-[#DEBBA5]/60">
                        Batal
                    </button>

                    <button type="button"
                    class="rounded-lg bg-[#6E402E] px-4 py-2.5 text-[10px] font-semibold text-white transition hover:bg-[#593323]">
                        Simpan Password
                    </button>
                </div>
            </form>
        </section>
    </main>

    </div>
</body>
</html>