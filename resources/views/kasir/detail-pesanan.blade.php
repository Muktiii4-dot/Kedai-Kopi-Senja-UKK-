
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<div class="flex h-screen w-full overflow-hidden">

    <x-sidebar-kasir />

    <main class="ml-64 flex min-h-screen min-w-0 flex-1 flex-col px-5 py-6 sm:px-7 lg:px-9">

        {{-- Header --}}
        <div class="mb-5 flex items-center justify-between gap-3">
            <div>
                <a
                    href="{{ route('kasir.list-pesanan') }}"
                    class="text-xs font-semibold text-earthy/60 hover:text-earthy"
                >
                    ← Kembali ke List Pesanan
                </a>

                <h1 class="mt-2 text-2xl font-bold tracking-tight text-earthy">
                    Detail Pesanan
                </h1>
            </div>

            @php
                $statusClass = match ($order->status) {
                    'Baru' => 'bg-blue-100 text-blue-700',
                    'Diproses' => 'bg-amber-100 text-amber-700',
                    'Selesai' => 'bg-green-100 text-green-700',
                    'Dibatalkan' => 'bg-red-100 text-red-700',
                    default => 'bg-wood/40 text-earthy',
                };
            @endphp

            <span class="rounded-full px-4 py-2 text-xs font-bold {{ $statusClass }}">
                {{ $order->status }}
            </span>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Informasi Pesanan --}}
        <section class="mb-5 grid grid-cols-1 gap-4 md:grid-cols-3">

            <div class="rounded-xl border border-wood/70 bg-white/75 p-4">
                <p class="text-[10px] text-earthy/60">
                    Nomor Pesanan
                </p>

                <p class="mt-1 text-sm font-bold text-earthy">
                    {{ $order->nomor_order }}
                </p>
            </div>

            <div class="rounded-xl border border-wood/70 bg-white/75 p-4">
                <p class="text-[10px] text-earthy/60">
                    Meja dan Tanggal
                </p>

                <p class="mt-1 text-sm font-bold text-earthy">
                    Meja {{ $order->nomor_meja }}
                    ·
                    {{ $order->created_at->format('d/m/Y H:i') }}
                </p>
            </div>

            <div class="rounded-xl border border-wood/70 bg-white/75 p-4">
                <p class="text-[10px] text-earthy/60">
                    Metode Pembayaran
                </p>

                <p class="mt-1 text-sm font-bold text-earthy">
                    {{ $order->metode_pembayaran }}
                </p>
            </div>

        </section>

        {{-- Item Pesanan --}}
        <section class="overflow-hidden rounded-xl border border-wood/70 bg-white/75">

            <div class="border-b border-wood/50 px-4 py-3">
                <h2 class="text-sm font-bold text-earthy">
                    Item Pesanan
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-earthy">

                    <thead class="bg-wood/25">
                        <tr>
                            <th class="px-4 py-3">Menu</th>
                            <th class="px-4 py-3 text-center">Jumlah</th>
                            <th class="px-4 py-3 text-right">Harga Satuan</th>
                            <th class="px-4 py-3 text-right">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-wood/40">

                        @foreach ($order->details as $detail)
                            <tr>
                                <td class="px-4 py-3 font-semibold">
                                    {{ $detail->nama_menu }}
                                </td>

                                <td class="px-4 py-3 text-center">
                                    {{ $detail->jumlah }}
                                </td>

                                <td class="px-4 py-3 text-right">
                                    Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-3 text-right">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

            {{-- Rincian Pembayaran --}}
            <div class="ml-auto max-w-sm space-y-2 border-t border-wood/50 bg-[#F3E9E1]/40 p-4 text-xs text-earthy">

                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span>
                        Rp {{ number_format($order->subtotal, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span>Service charge (5%)</span>
                    <span>
                        Rp {{ number_format($order->service_charge, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span>Pajak (10%)</span>
                    <span>
                        Rp {{ number_format($order->pajak, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex justify-between border-t border-wood pt-2 text-sm font-bold">
                    <span>Total</span>
                    <span>
                        Rp {{ number_format($order->total, 0, ',', '.') }}
                    </span>
                </div>

            </div>
        </section>

        {{-- Tindakan Pesanan --}}
        @if ($order->status === 'Baru' || $order->status === 'Diproses')

            <section class="mt-5 rounded-xl border border-wood/70 bg-white/75 p-4">

                <h2 class="mb-3 text-sm font-bold text-earthy">
                    Tindakan Pesanan
                </h2>

                <div class="flex flex-wrap gap-2">

                    {{-- Baru -> Diproses --}}
                    @if ($order->status === 'Baru')

                        <form
                            method="POST"
                            action="{{ route('kasir.pesanan.status', $order) }}"
                        >
                            @csrf
                            @method('PATCH')

                            <input
                                type="hidden"
                                name="status"
                                value="Diproses"
                            >

                            <button
                                type="submit"
                                class="rounded-lg bg-amber-100 px-4 py-2.5 text-xs font-semibold text-amber-700 hover:bg-amber-200 transition"
                            >
                                Tandai Diproses
                            </button>
                        </form>

                    {{-- Diproses -> Selesai --}}
                    @elseif ($order->status === 'Diproses')

                        <form
                            method="POST"
                            action="{{ route('kasir.pesanan.status', $order) }}"
                        >
                            @csrf
                            @method('PATCH')

                            <input
                                type="hidden"
                                name="status"
                                value="Selesai"
                            >

                            <button
                                type="submit"
                                class="rounded-lg bg-green-100 px-4 py-2.5 text-xs font-semibold text-green-700 hover:bg-green-200 transition"
                            >
                                Tandai Selesai
                            </button>
                        </form>

                    @endif

                </div>

            </section>

        @endif

    </main>
</div>

</body>
</html>
