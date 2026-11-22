
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Pesanan | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div
        class="flex h-screen w-full overflow-hidden"
        x-data="{
            search: '',
            statusFilter: 'Semua'
        }"
    >
        <x-sidebar-kasir />

        <main class="flex-1 flex flex-col bg-ivory overflow-hidden px-7 py-6">

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
                <div>
                    <h1 class="text-xl font-bold text-earthy">
                        List Pesanan
                    </h1>
                    <p class="mt-1 text-xs text-earthy/60">
                        Kelola dan pantau seluruh pesanan yang masuk.
                    </p>
                </div>

                <div class="relative w-full sm:w-72">
                    <input
                        type="text"
                        x-model="search"
                        placeholder="Cari nomor pesanan atau meja..."
                        class="w-full px-3.5 py-2 text-sm bg-white/80 border border-wood rounded-lg text-earthy placeholder:text-earthy/45 focus:outline-none focus:border-earthy focus:ring-2 focus:ring-earthy/10 transition"
                    >
                </div>
            </div>

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-xs text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Filter Status --}}
            <div class="flex items-center gap-2.5 mb-5 flex-wrap">
                <span class="mr-1 text-xs font-semibold text-earthy/60">
                    Status:
                </span>

                @foreach (['Semua', 'Baru', 'Diproses', 'Selesai', 'Dibatalkan'] as $status)
                    <button
                        type="button"
                        @click="statusFilter = '{{ $status }}'"
                        :class="statusFilter === '{{ $status }}'
                            ? 'bg-earthy text-ivory border-earthy font-semibold'
                            : 'bg-white/70 text-earthy border-wood hover:bg-wood/30'"
                        class="px-4 py-1.5 rounded-full text-xs border transition cursor-pointer"
                    >
                        {{ $status }}
                    </button>
                @endforeach
            </div>

            {{-- Tabel Pesanan --}}
            <section class="flex-1 min-h-0 min-w-0 overflow-hidden rounded-xl border border-wood/70 bg-white/75 shadow-sm flex flex-col">

                <div class="flex-1 overflow-auto custom-scrollbar">
                    <table class="w-full min-w-[850px] text-left text-sm text-earthy">

                        <thead class="sticky top-0 z-10 bg-wood/40 text-xs text-earthy/70">
                            <tr>
                                <th class="px-5 py-4 font-semibold">No</th>
                                <th class="px-5 py-4 font-semibold">Nomor Pesanan</th>
                                <th class="px-5 py-4 font-semibold">Meja</th>
                                <th class="px-5 py-4 font-semibold">Pembayaran</th>
                                <th class="px-5 py-4 font-semibold">Status</th>
                                <th class="px-5 py-4 font-semibold">Total Harga</th>
                                <th class="px-5 py-4 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-wood/40">
                            @forelse ($orders as $order)
                                <tr
                                    class="hover:bg-wood/10 transition"
                                    data-search-key="{{ strtolower($order->nomor_order) }} {{ $order->nomor_meja }}"
                                    data-status="{{ $order->status }}"
                                    x-show="($el.dataset.searchKey || '').includes(search.toLowerCase()) && (statusFilter === 'Semua' || statusFilter === $el.dataset.status)"
                                >
                                    <td class="px-5 py-4 text-xs text-earthy/70">
                                        {{ $orders->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="text-xs font-bold text-earthy">
                                            {{ $order->nomor_order }}
                                        </p>
                                        <p class="mt-1 max-w-xs truncate text-[11px] text-earthy/55">
                                            {{ $order->details->pluck('nama_menu')->join(', ') }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4 text-xs text-earthy">
                                        Meja {{ $order->nomor_meja }}
                                    </td>

                                    <td class="px-5 py-4 text-xs text-earthy">
                                        {{ $order->metode_pembayaran }}
                                    </td>

                                    <td class="px-5 py-4">
                                        @php
                                            $statusClass = match ($order->status) {
                                                'Baru' => 'bg-blue-100 text-blue-700',
                                                'Diproses' => 'bg-amber-100 text-amber-700',
                                                'Selesai' => 'bg-green-100 text-green-700',
                                                'Dibatalkan' => 'bg-red-100 text-red-700',
                                                default => 'bg-wood/40 text-earthy',
                                            };
                                        @endphp

                                        <span class="inline-flex rounded-full px-3 py-1 text-[10px] font-semibold {{ $statusClass }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 text-xs font-bold text-earthy">
                                        Rp {{ number_format($order->total, 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        <a
                                            href="{{ route('kasir.pesanan.show', $order) }}"
                                            class="inline-flex items-center justify-center rounded-lg bg-earthy px-4 py-2 text-[11px] font-semibold text-ivory hover:bg-[#543020] transition"
                                        >
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-12 text-center">
                                        <p class="text-sm font-semibold text-earthy">
                                            Belum ada pesanan.
                                        </p>
                                        <p class="mt-1 text-xs text-earthy/55">
                                            Pesanan yang masuk akan ditampilkan di sini.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="flex flex-col justify-between gap-3 border-t border-wood/50 bg-[#F3E9E1]/50 px-5 py-4 sm:flex-row sm:items-center">
                    <p class="text-[11px] text-earthy/60">
                        Menampilkan {{ $orders->firstItem() ?? 0 }}
                        sampai {{ $orders->lastItem() ?? 0 }}
                        dari {{ $orders->total() }} pesanan
                    </p>

                    <div class="text-xs">
                        {{ $orders->links() }}
                    </div>
                </div>
            </section>
        </main>
    </div>

    {{-- Pertahankan perilaku draft setelah pesanan berhasil disimpan --}}
    @if (session('success'))
        <script>
            sessionStorage.removeItem('kasir-order-draft');
        </script>
    @endif
</body>
</html>
