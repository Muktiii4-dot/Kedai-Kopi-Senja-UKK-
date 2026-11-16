<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password Pelanggan | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div x-data="posApp({{ Js::from($menus) }})" class="flex h-screen w-full overflow-hidden">

    <aside class="w-64 shrink-0 bg-[#F3E9E1] border-r border-wood/70 rounded-r-2xl flex flex-col justify-between z-10">
        <div>
            <div class="p-5 border-b border-wood/60 flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-wood/50 border border-earthy/20 flex items-center justify-center shrink-0">
                    <img src="" alt="">
                </div>
                <span class="font-semibold text-base tracking-tight text-earthy">Kedai Kopi Senja</span>
            </div>

            <nav class="p-3 space-y-1.5 mt-1">
                <a href="{{ route('kasir.input-pesanan') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg bg-earthy text-ivory font-medium text-sm shadow-xs">
                    <span>Input Pesanan</span>
                </a>

                <a href="{{ route('kasir.list-pesanan') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-earthy/80 hover:bg-wood/40 hover:text-earthy font-medium text-sm transition">
                    <span>List Pesanan</span>
                </a>

                <a href="{{ route('kasir.reset-password') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-earthy/80 hover:bg-wood/40 hover:text-earthy font-medium text-sm transition">
                    <span>Reset Password Pelanggan</span>
                </a>

                <a href="{{ route('kasir.pengaturan') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-earthy/80 hover:bg-wood/40 hover:text-earthy font-medium text-sm transition">
                    <span>Pengaturan</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-wood/60 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-full bg-ivory border border-wood flex items-center justify-center shrink-0 text-xs font-bold text-earthy">
                    {{ substr(auth()->user()->name ?? 'NK', 0, 2) }}
                </div>
                <div class="truncate">
                    <p class="text-xs font-semibold text-earthy truncate">{{ auth()->user()->name ?? 'Nama Kasir' }}</p>
                    <p class="text-[11px] text-earthy/65 truncate">{{ auth()->user()->email ?? 'kasir@email.com' }}</p>
                </div>
            </div>
            <form method="POST" action="#">
                @csrf
                <button type="submit" title="Keluar"
                        class="p-2 rounded-lg bg-ivory border border-wood hover:bg-wood/40 text-earthy transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>
        </div>
    </aside>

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