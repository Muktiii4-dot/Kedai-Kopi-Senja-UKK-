<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password Pelanggan | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="flex h-screen w-full overflow-hidden">

    <x-sidebar-kasir />

    <main class="ml-64 flex min-h-screen min-w-0 flex-1 flex-col px-5 py-6 sm:px-7 lg:px-9">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-earthy">Reset Password Pelanggan</h1>
            <div class="relative w-full sm:w-72 lg:w-80">
                <input type="text" x-model="search" placeholder="Cari Akun..."
                    class="w-full px-3.5 py-2 text-sm bg-white/80 border border-wood rounded-lg text-earthy placeholder:text-earthy/45 focus:outline-none focus:border-earthy">
            </div>
        </div>

        <section class="mb-5 flex flex-wrap items-center gap-2">
            <span class="mr-1 text-xs font-medium text-earthy/60">Status Akun</span>

            <button type="button" data-filter="semua" class="filter-btn rounded-full border border-earthy bg-earthy px-3.5 font-semibold text-ivory transition">
                Semua
            </button>

            <button type="button" data-filter="aktif" class="filter-btn rounded-full border border-earthy bg-earthy px-3.5 font-semibold text-ivory transition">
                Aktif
            </button>

            <button type="button" data-filter="nonaktif" class="filter-btn rounded-full border border-earthy bg-earthy px-3.5 font-semibold text-ivory transition">
                Nonaktif
            </button>
        </section>

        <section class="min-w-0 overflow-hidden rounded-xl border border-wood/70 bg-white/80 shadow-sm">
            <div class="custom-scrollbar overflow-x-auto">
                <table class="w-full min-w-[850px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-wood/60 bg-[#F3E9E1]">
                            <th class="px-5 py-3.5 text-[11px] font-bold text-earthy">Pelanggan</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold text-earthy">Email</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold text-earthy">No Telepon</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold text-earthy">Status Akun</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold text-earthy">Aksi</th>
                        </tr>
                    </thead>

                    <tbody  id="akunTable" class="divide-y divide-wood/40">

                    </tbody>
                </table>

                @if ($orders->isEmpty())
                    <div class="p-4 text-center text-sm text-earthy/60">
                        Tidak ada pesanan.
                    </div>
                @endif
            </div>

            <div class="flex flex-col justify-between gap-4 border-t border-wood/50 bg-[#F3E9E1]/40 px-5 py-4 sm:flex-row sm:items-center">
                <p id="paginationInfo" class="text-[11px] text-earthy/60">Menampilkan data pesanan</p>

                <div class="flex items-center gap-2">
                    <button id="prevPageBtn" class="rounded-lg border border-earthy/50 bg-[#F3E9E1]/40 px-3 py-1.5 text-xs font-semibold text-earthy/60 transition hover:bg-[#F3E9E1]/60" disabled>
                        Sebelumnya
                    </button>
                    <button id="nextPageBtn" class="rounded-lg border border-earthy/50 bg-[#F3E9E1]/40 px-3 py-1.5 text-xs font-semibold text-earthy/60 transition hover:bg-[#F3E9E1]/60" disabled>
                        Berikutnya
                    </button>
                </div>
            </div>
        </section>
    </main>
    
    </div>
</body>
</html>