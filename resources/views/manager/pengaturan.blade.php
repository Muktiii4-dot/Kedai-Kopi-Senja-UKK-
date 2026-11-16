<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan | Kedai Kopi Senja</title>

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
                <a href="{{ route('manager.laporan') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg bg-earthy text-ivory font-medium text-sm shadow-xs">
                    <span>Laporan</span>
                </a>

                <a href="{{ route('manager.kelola-bahan') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-earthy/80 hover:bg-wood/40 hover:text-earthy font-medium text-sm transition">
                    <span>Kelola Bahan</span>
                </a>

                <a href="{{ route('manager.kelola-menu') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-earthy/80 hover:bg-wood/40 hover:text-earthy font-medium text-sm transition">
                    <span>Kelola Menu</span>
                </a>

                <a href="{{ route('manager.kelola-resep') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-earthy/80 hover:bg-wood/40 hover:text-earthy font-medium text-sm transition">
                    <span>Kelola Resep</span>
                </a>
                <a href="{{ route('manager.pengaturan') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-earthy/80 hover:bg-wood/40 hover:text-earthy font-medium text-sm transition">
                    <span>Pengaturan</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-wood/60 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-full bg-ivory border border-wood flex items-center justify-center shrink-0 text-xs font-bold text-earthy">
                    {{ substr(auth()->user()->name ?? 'M', 0, 1) }}
                </div>
                <div class="truncate">
                    <p class="text-xs font-semibold text-earthy truncate">{{ auth()->user()->name ?? 'Nama Manager' }}</p>
                    <p class="text-[11px] text-earthy/65 truncate">{{ auth()->user()->email ?? 'manager@email.com' }}</p>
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

    <main class="ml-64 flex min-h-screen min-w-0 flex-1 flex-col px-7 py-6 lg:px-9">
        <header class="mb-7">
            <h1 class="text-xl font-bold tracking-tight text-earthy">Pengaturan</h1>
        </header>

        <div class="flex flex-col gap-7 lg:flex-row lg:gap-9">
            <aside class="w-full shrink-0 lg:w-52">
                <nav class="space-y-1">
                    <button type="button" data-tab="profile" class="settings-tab w-full rounded-lg px-3.5 py-2.5 text-left text-xs font-medium text-earthy/75 transition hover:bg-wood/25">
                        Profile Akun
                    </button>

                    <button type="button" data-tab="password" class="settings-tab w-full rounded-lg px-3.5 py-2.5 text-left text-xs font-medium text-earthy/75 transition hover:bg-wood/25">
                        Ubah Password
                    </button>
                </nav>
            </aside>
        </div>
    </main>
    
    </div>
</body>
</html>