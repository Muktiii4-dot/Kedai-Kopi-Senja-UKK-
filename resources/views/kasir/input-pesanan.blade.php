<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Pesanan | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="flex h-screen w-full overflow-hidden" x-data="kasirOrder(@js($menuOptions), @js($categories))">

    <x-sidebar-kasir />

    <main class="flex-1 flex flex-col bg-ivory overflow-hidden px-7 py-6">
        <div class="flex items-center justify-between gap-4 mb-4">
            <h1 class="text-xl font-bold text-earthy">List Menu</h1>
            <div class="relative w-72">
                <input type="text" x-model="search" placeholder="Cari menu"
                    class="w-full px-3.5 py-2 text-sm bg-white/80 border border-wood rounded-lg text-earthy placeholder:text-earthy/45 focus:outline-none focus:border-earthy">
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                <p class="mt-2 font-semibold">Draft keranjang dipertahankan. Periksa stok atau data pesanan lalu coba kembali.</p>
            </div>
        @endif

        <div class="flex items-center gap-2.5 mb-5 flex-wrap">
            <button
                type="button"
                @click="selectedCategory = 'Semua'"
                :class="selectedCategory === 'Semua'
                    ? 'bg-earthy text-ivory border-earthy font-semibold'
                    : 'bg-white/70 text-earthy border-wood hover:bg-wood/30'"
                class="px-4 py-1.5 rounded-full text-xs border transition cursor-pointer"
            >
                Semua
            </button>

            <template x-for="category in categories" :key="category">
                <button
                    type="button"
                    @click="selectedCategory = category"
                    :class="selectedCategory === category
                        ? 'bg-earthy text-ivory border-earthy font-semibold'
                        : 'bg-white/70 text-earthy border-wood hover:bg-wood/30'"
                    class="px-4 py-1.5 rounded-full text-xs border transition cursor-pointer"
                    x-text="category"
                ></button>
            </template>
        </div>

        <div class="flex-1 overflow-y-auto pr-1">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <template x-for="item in filteredMenus" :key="item.id">
                    <div class="bg-white/75 border border-wood rounded-xl p-3 flex flex-col justify-between hover:border-earthy/60 transition">
                        <div>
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

                <template x-if="filteredMenus.length === 0">
                    <div class="col-span-full py-16 text-center">
                        <p class="text-sm font-semibold text-earthy">
                            Menu tidak ditemukan.
                        </p>
                        <p class="mt-1 text-xs text-earthy/60">
                            Silahkan pilih kategori lain atau gunakan kata kunci berbeda.
                        </p>
                    </div>
                </template>
            </div>
        </div>
    </main>

    <aside class="w-85 shrink-0 bg-[#FBF8F5] border-l border-wood/70 flex flex-col justify-between">
        <div class="p-5 flex-1 flex flex-col overflow-hidden">
            <h2 class="text-base font-bold text-earthy mb-3.5">Mencatat Pesanan</h2>

            <div class="grid grid-cols-2 gap-2.5 mb-4">
                <select x-model="tableNumber" class="w-full px-3 py-2 text-xs bg-white border border-wood rounded-lg text-earthy focus:outline-none focus:border-earthy">
                    <option value="">Pilih Meja</option>
                    @for ($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}">Meja {{ $i }}</option>
                    @endfor
                </select>

                <select x-model="paymentMethod" class="w-full px-3 py-2 text-xs bg-white border border-wood rounded-lg text-earthy focus:outline-none focus:border-earthy">
                    <option value="Cash">Cash</option>
                    <option value="Qris">QRIS</option>
                </select>
            </div>

            <div class="flex-1 overflow-y-auto divide-y divide-dashed divide-wood">
                <template x-if="cart.length === 0">
                    <div class="py-12 text-center text-xs text-earthy/50">
                        Belum ada menu yang dipilih.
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

        <div class="p-5 bg-[#F3E9E1]/60 border-t border-wood/70">
            <div class="space-y-1.5 text-xs mb-4">
                <div class="flex justify-between text-earthy/80">
                    <span>Subtotal</span>
                    <span x-text="formatRupiah(subtotal)"></span>
                </div>
                <div class="flex justify-between text-earthy/80">
                    <span>Service Charge (5%)</span>
                    <span x-text="formatRupiah(serviceCharge)"></span>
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
                        class="py-2.5 px-4 rounded-lg border border-wood bg-ivory hover:bg-wood/35 text-earthy text-xs font-semibold transition cursor-pointer">
                    <span x-text="loading ? 'Menyimpan...' : 'Simpan pesanan'"></span>
                </button>
            </div>
        </div>
    </aside>

    <form x-ref="orderForm" action="{{ route('kasir.simpan-pesanan') }}" method="POST" class="hidden">
        @csrf

        <input type="hidden" name="nomor_meja" :value="tableNumber">
        <input type="hidden" name="metode_pembayaran" :value="paymentMethod">

        <template x-for="(item, index) in cart" :key="item.id">
            <div>
                <input
                    type="hidden"
                    :name="`items[${index}][id_menu]`"
                    :value="item.id"
                >

                <input
                    type="hidden"
                    :name="`items[${index}][jumlah]`"
                    :value="item.qty"
                >
            </div>
        </template>
    </form>

    </div>
</body>
</html>