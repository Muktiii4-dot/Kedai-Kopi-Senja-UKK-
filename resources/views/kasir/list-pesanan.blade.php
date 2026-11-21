<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Pesanan | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="flex h-screen w-full overflow-hidden">

    <x-sidebar-kasir />

    
    <main x-data="{ search: '', statusFilter: 'Semua' }" class="ml-64 flex min-h-screen min-w-0 flex-1 flex-col px-5 py-6 sm:px-7 lg:px-9">
        <div class="mb-5">
            <h1 class="text-2xl font-bold tracking-tight text-earthy">
                List Pesanan
            </h1>

            <div class="relative mt-3 w-full sm:w-72 lg:w-80">
                <input
                    type="text"
                    x-model="search"
                    placeholder="Cari nomor pesanan atau meja..."
                    class="w-full px-3.5 py-2 text-sm bg-white/80 border border-wood rounded-lg text-earthy placeholder:text-earthy/45 focus:outline-none focus:border-earthy"
                >
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <section class="mb-5 space-y-4">
            <div class="flex flex-wrap items-center gap-2">
                <span class="mr-1 text-xs font-semibold text-earthy/60">
                    Status
                </span>

                @foreach (['Semua', 'Baru', 'Diproses', 'Selesai', 'Dibatalkan'] as $status)
                    <button
                        type="button"
                        @click="statusFilter = '{{ $status }}'"
                        :class="statusFilter === '{{ $status }}'
                            ? 'bg-earthy text-ivory border-earthy font-semibold'
                            : 'bg-white/70 text-earthy border-wood hover:bg-wood/30'"
                        class="rounded-full border px-4 py-1.5 text-xs transition"
                    >
                        {{ $status }}
                    </button>
                @endforeach
            </div>
        </section>

        <section class="min-w-0 overflow-hidden rounded-2xl border border-wood/70 bg-white/75 shadow-sm">
            <div class="custom-scrollbar overflow-x-auto">
                <table class="w-full text-left text-sm text-earthy">
                    <thead class="bg-wood/50 text-xs uppercase text-earthy/70">
                        <tr>
                            <th class="px-6 py-3">No</th>
                            <th class="px-6 py-3">Nomor Pesanan</th>
                            <th class="px-6 py-3">Meja</th>
                            <th class="px-6 py-3">Pembayaran</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Total Harga</th>
                            <th class="px-6 py-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-earthy/20">
                        @forelse ($orders as $order)
                            <tr
                                class="bg-white border-b border-earthy/20 hover:bg-earthy/10 transition"
                                data-search-key="{{ strtolower($order->nomor_order) }} {{ $order->nomor_meja }}"
                                data-status="{{ $order->status }}"
                                x-show="($el.dataset.searchKey || '').includes(search.toLowerCase()) && (statusFilter === 'Semua' || statusFilter === $el.dataset.status)"
                            >
                                <td class="px-6 py-4">
                                    {{ $orders->firstItem() + $loop->index }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="font-semibold">
                                        {{ $order->nomor_order }}
                                    </div>
                                    <div class="mt-1 text-xs text-earthy/60">
                                        {{ $order->details->pluck('nama_menu')->join(', ') }}
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    Meja {{ $order->nomor_meja }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $order->metode_pembayaran }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="rounded-full bg-wood/40 px-3 py-1 text-xs font-semibold">
                                        {{ $order->status }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 font-semibold">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('kasir.pesanan.show', $order) }}" class="rounded-lg bg-earthy px-3 py-2 text-xs font-semibold text-white hover:bg-[#543020]">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-sm text-earthy/60">
                                    Belum ada pesanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col justify-between gap-4 border-t border-wood/50 bg-[#F3E9E1]/40 px-5 py-4 sm:flex-row sm:items-center">
                <p class="text-[11px] text-earthy/60">
                    Menampilkan {{ $orders->firstItem() ?? 0 }}
                    sampai {{ $orders->lastItem() ?? 0 }}
                    dari {{ $orders->total() }} pesanan
                </p>

                <div class="flex items-center gap-2 text-xs">
                    {{ $orders->links() }}
                </div>
            </div>
        </section>
    </main>

    </div>
    @if (session('success'))
        <script>sessionStorage.removeItem('kasir-order-draft');</script>
    @endif
</body>
</html>