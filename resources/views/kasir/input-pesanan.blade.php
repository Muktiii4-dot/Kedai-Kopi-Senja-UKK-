<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir | Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div x-data="posApp({{ Js::from($menus) }})" class="flex h-screen w-full overflow-hidden">

    <!-- 1. SIDEBAR KIRI -->
    <aside class="w-64 shrink-0 bg-[#F3E9E1] border-r border-wood/70 rounded-r-2xl flex flex-col justify-between z-10">
        <div>
            <!-- Header Logo -->
            <div class="p-5 border-b border-wood/60 flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-wood/50 border border-earthy/20 flex items-center justify-center shrink-0">
                    <img src="" alt="">
                </div>
                <span class="font-semibold text-base tracking-tight text-earthy">Kedai Kopi Senja</span>
            </div>

            <!-- Navigasi Menu -->
            <nav class="p-3 space-y-1.5 mt-1">
                <a href="{{ route('kasir.input-pesanan') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg bg-earthy text-ivory font-medium text-sm shadow-xs">
                    <span>Input Pesanan</span>
                </a>

                <a href="#"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-earthy/80 hover:bg-wood/40 hover:text-earthy font-medium text-sm transition">
                    <span>List Pesanan</span>
                </a>

                <a href="#"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-earthy/80 hover:bg-wood/40 hover:text-earthy font-medium text-sm transition">
                    <span>Reset Password Pelanggan</span>
                </a>

                <a href="#"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-earthy/80 hover:bg-wood/40 hover:text-earthy font-medium text-sm transition">
                    <span>Pengaturan</span>
                </a>
            </nav>
        </div>

        <!-- Profil Kasir & Logout -->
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

    <!-- 2. AREA TENGAH (LIST MENU) -->
    <main class="flex-1 flex flex-col bg-ivory overflow-hidden px-7 py-6">
        <!-- Header & Search Bar -->
        <div class="flex items-center justify-between gap-4 mb-4">
            <h1 class="text-xl font-bold text-earthy">List Menu</h1>
            <div class="relative w-72">
                <input type="text" x-model="search" placeholder="Cari menu"
                        class="w-full px-3.5 py-2 text-sm bg-white/80 border border-wood rounded-lg text-earthy placeholder:text-earthy/45 focus:outline-none focus:border-earthy">
            </div>
        </div>

        <!-- Filter Kategori Pills -->
        <div class="flex items-center gap-2.5 mb-5 flex-wrap">
            @foreach($categories as $category)
                <button type="button"
                        @click="selectedCategory = '{{ $category }}'"
                        :class="selectedCategory === '{{ $category }}'
                            ? 'bg-earthy text-ivory border-earthy font-semibold'
                            : 'bg-white/70 text-earthy border-wood hover:bg-wood/30'"
                        class="px-4 py-1.5 rounded-full text-xs border transition cursor-pointer">
                    {{ $category }}
                </button>
            @endforeach
        </div>

        <!-- Grid Kartu Menu (4 Kolom) -->
        <div class="flex-1 overflow-y-auto pr-1">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <template x-for="item in filteredMenus" :key="item.id">
                    <div class="bg-white/75 border border-wood rounded-xl p-3 flex flex-col justify-between hover:border-earthy/60 transition">
                        <div>
                            <!-- Placeholder Gambar -->
                            <div class="w-full aspect-4/3 rounded-lg bg-wood/35 border border-wood/50 flex items-center justify-center mb-3 overflow-hidden">
                                <template x-if="item.image">
                                    <img :src="item.image" :alt="item.name" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!item.image">
                                    <span class="text-xs font-medium text-earthy/60">Gambar</span>
                                </template>
                            </div>
                            <h3 class="text-sm font-bold text-earthy" x-text="item.name"></h3>
                        </div>

                        <div class="flex items-center justify-between mt-2.5">
                            <span class="text-xs font-medium text-earthy/75" x-text="formatRupiah(item.price)"></span>
                            <button type="button" @click="addToCart(item)"
                                    class="w-7 h-7 rounded-md bg-wood/45 hover:bg-earthy hover:text-ivory text-earthy border border-wood flex items-center justify-center font-bold text-sm transition cursor-pointer">
                                +
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </main>

    <!-- 3. PANEL KANAN (MENCATAT PESANAN) -->
    <aside class="w-85 shrink-0 bg-[#FBF8F5] border-l border-wood/70 flex flex-col justify-between">
        <div class="p-5 flex-1 flex flex-col overflow-hidden">
            <h2 class="text-base font-bold text-earthy mb-3.5">Mencatat Pesanan</h2>

            <!-- Input No. Meja & Nama Pelanggan -->
            <div class="grid grid-cols-2 gap-2.5 mb-4">
                <input type="text" x-model="tableNumber" placeholder="No. meja"
                        class="w-full px-3 py-2 text-xs bg-white border border-wood rounded-lg text-earthy placeholder:text-earthy/45 focus:outline-none focus:border-earthy">
                <input type="text" x-model="customerName" placeholder="Nama pelanggan"
                        class="w-full px-3 py-2 text-xs bg-white border border-wood rounded-lg text-earthy placeholder:text-earthy/45 focus:outline-none focus:border-earthy">
            </div>

            <!-- Daftar Item Pesanan -->
            <div class="flex-1 overflow-y-auto divide-y divide-dashed divide-wood">
                <template x-if="cart.length === 0">
                    <div class="py-12 text-center text-xs text-earthy/50">
                        Belum ada menu dipilih.
                    </div>
                </template>

                <template x-for="item in cart" :key="item.id">
                    <div class="py-3 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-10 h-10 rounded-lg bg-wood/35 border border-wood/60 shrink-0"></div>
                            <div class="truncate">
                                <p class="text-xs font-bold text-earthy truncate" x-text="item.name"></p>
                                <p class="text-[11px] text-earthy/70" x-text="formatRupiah(item.price)"></p>
                            </div>
                        </div>

                        <!-- Kontrol Kuantitas (- qty +) -->
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" @click="updateQty(item.id, -1)"
                                    class="w-6 h-6 rounded border border-wood bg-ivory hover:bg-wood/40 text-earthy text-xs font-bold flex items-center justify-center cursor-pointer">
                                -
                            </button>
                            <span class="w-5 text-center text-xs font-semibold text-earthy" x-text="item.qty"></span>
                            <button type="button" @click="updateQty(item.id, 1)"
                                    class="w-6 h-6 rounded border border-wood bg-ivory hover:bg-wood/40 text-earthy text-xs font-bold flex items-center justify-center cursor-pointer">
                                +
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Ringkasan Pembayaran & Tombol Aksi -->
        <div class="p-5 bg-[#F3E9E1]/60 border-t border-wood/70">
            <div class="space-y-1.5 text-xs mb-4">
                <div class="flex justify-between text-earthy/80">
                    <span>Subtotal</span>
                    <span x-text="formatRupiah(subtotal)"></span>
                </div>
                <div class="flex justify-between text-earthy/80">
                    <span>Pajak (10%)</span>
                    <span x-text="formatRupiah(tax)"></span>
                </div>
                <div class="flex justify-between text-sm font-bold text-earthy pt-1">
                    <span>Total</span>
                    <span x-text="formatRupiah(total)"></span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <button type="button" @click="resetOrder()"
                        class="py-2.5 px-4 rounded-lg border border-wood bg-ivory hover:bg-wood/35 text-earthy text-xs font-semibold transition cursor-pointer">
                    Batalkan
                </button>
                <button type="button" @click="submitOrder()" :disabled="loading"
                        class="py-2.5 px-4 rounded-lg bg-earthy hover:bg-earthy/90 text-ivory text-xs font-semibold transition cursor-pointer disabled:opacity-50">
                    <span x-text="loading ? 'Menyimpan...' : 'Simpan pesanan'"></span>
                </button>
            </div>
        </div>
    </aside>

    </div>
</body>
</html>