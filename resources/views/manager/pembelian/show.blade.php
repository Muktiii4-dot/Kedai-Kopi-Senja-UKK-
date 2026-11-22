
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembelian #{{ $purchase->id }} - Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8F3ED] text-[#3B2A22]">

<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">

    <!-- Header -->
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <p class="text-sm font-medium text-[#A17C66]">
                Manajemen Persediaan
            </p>

            <h1 class="mt-1 text-3xl font-bold">
                Detail Pembelian #{{ $purchase->id }}
            </h1>

            <p class="mt-2 text-sm text-[#80685A]">
                Informasi lengkap transaksi pembelian bahan.
            </p>
        </div>

    </div>

    <div class="mt-5">
        <a href="{{ route('manager.pembelian.index') }}"
            class="text-sm font-semibold text-[#6E402E] hover:text-[#A17C66]">
            ← Kembali ke daftar pembelian
        </a>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="mt-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- Information -->
    <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-black/5">

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <h2 class="text-lg font-bold">
                Informasi Pembelian
            </h2>

            @if($purchase->status === 'pending')

                <span class="inline-flex w-fit rounded-full bg-amber-100 px-3 py-1.5 text-sm font-semibold text-amber-800">
                    Pending
                </span>

            @elseif($purchase->status === 'received')

                <span class="inline-flex w-fit rounded-full bg-green-100 px-3 py-1.5 text-sm font-semibold text-green-800">
                    Received
                </span>

            @elseif($purchase->status === 'cancelled')

                <span class="inline-flex w-fit rounded-full bg-red-100 px-3 py-1.5 text-sm font-semibold text-red-800">
                    Cancelled
                </span>

            @else

                <span class="inline-flex w-fit rounded-full bg-gray-100 px-3 py-1.5 text-sm font-semibold text-gray-800">
                    {{ ucfirst($purchase->status) }}
                </span>

            @endif

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

            <div class="rounded-xl bg-[#FCFAF8] p-4">
                <p class="text-sm text-[#80685A]">
                    ID Pembelian
                </p>

                <p class="mt-1 font-bold">
                    #{{ $purchase->id }}
                </p>
            </div>

            <div class="rounded-xl bg-[#FCFAF8] p-4">
                <p class="text-sm text-[#80685A]">
                    Tanggal Pembelian
                </p>

                <p class="mt-1 font-bold">
                    {{ $purchase->tanggal_pembelian->format('d/m/Y') }}
                </p>
            </div>

            <div class="rounded-xl bg-[#FCFAF8] p-4">
                <p class="text-sm text-[#80685A]">
                    Supplier
                </p>

                <p class="mt-1 font-bold">
                    {{ $purchase->supplier_nama ?? '-' }}
                </p>
            </div>

            <div class="rounded-xl bg-[#FCFAF8] p-4">
                <p class="text-sm text-[#80685A]">
                    Manager
                </p>

                <p class="mt-1 font-bold">
                    {{ $purchase->manager->name ?? '-' }}
                </p>
            </div>

            <div class="rounded-xl bg-[#FCFAF8] p-4">
                <p class="text-sm text-[#80685A]">
                    Sumber Harga
                </p>

                <p class="mt-1 font-bold">
                    {{ ucfirst($purchase->sumber_harga ?? 'manual') }}
                </p>
            </div>

            <div class="rounded-xl bg-[#FCFAF8] p-4">
                <p class="text-sm text-[#80685A]">
                    Status
                </p>

                <p class="mt-1 font-bold">
                    {{ ucfirst($purchase->status) }}
                </p>
            </div>

        </div>

        <div class="mt-5 rounded-xl bg-[#FCFAF8] p-4">

            <p class="text-sm text-[#80685A]">
                Catatan
            </p>

            <p class="mt-2 whitespace-pre-line">
                {{ $purchase->catatan ?? '-' }}
            </p>

        </div>

        @if($purchase->received_at)

            <div class="mt-4 rounded-xl border border-green-200 bg-green-50 p-4">

                <p class="text-sm font-semibold text-green-800">
                    Pembelian diterima
                </p>

                <p class="mt-1 text-sm text-green-700">
                    {{ $purchase->received_at->format('d/m/Y H:i') }}
                </p>

            </div>

        @endif

        @if($purchase->cancelled_at)

            <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4">

                <p class="text-sm font-semibold text-red-800">
                    Pembelian dibatalkan
                </p>

                <p class="mt-1 text-sm text-red-700">
                    {{ $purchase->cancelled_at->format('d/m/Y H:i') }}
                </p>

            </div>

        @endif

    </div>

    <!-- Details -->
    <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-black/5">

        <h2 class="text-lg font-bold">
            Detail Bahan
        </h2>

        <p class="mt-2 text-sm text-[#80685A]">
            Rincian jumlah, harga dan subtotal setiap bahan.
        </p>

        <div class="mt-5 overflow-x-auto">

            <table class="min-w-full divide-y divide-[#EEE5DD]">

                <thead class="bg-[#F8F3ED]">

                    <tr>

                        <th class="px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#80685A]">
                            Bahan
                        </th>

                        <th class="px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#80685A]">
                            Jumlah Dibeli
                        </th>

                        <th class="px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#80685A]">
                            Jumlah Diterima
                        </th>

                        <th class="px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#80685A]">
                            Harga / Unit Dasar
                        </th>

                        <th class="px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#80685A]">
                            Subtotal
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-[#EEE5DD]">

                    @foreach($purchase->details as $detail)

                        <tr>

                            <td class="px-4 py-4 font-semibold">
                                {{ $detail->nama_bahan ?? $detail->ingredient->nama_bahan ?? '-' }}
                            </td>

                            <td class="px-4 py-4">
                                {{ number_format($detail->jumlah, 3, ',', '.') }}
                                {{ $detail->satuan_dasar }}
                            </td>

                            <td class="px-4 py-4">
                                {{ number_format($detail->jumlah_diterima, 3, ',', '.') }}
                                {{ $detail->satuan_dasar }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-4">
                                Rp{{ number_format($detail->harga_satuan, 4, ',', '.') }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-4 font-semibold">
                                Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <!-- Total -->
        <div class="mt-6 flex justify-end">

            <div class="w-full rounded-xl bg-[#F8F3ED] p-5 sm:max-w-sm">

                <p class="text-sm text-[#80685A]">
                    Total Pembelian
                </p>

                <h2 class="mt-1 text-2xl font-bold text-[#6E402E]">
                    Rp{{ number_format($purchase->total_pembelian, 0, ',', '.') }}
                </h2>

            </div>

        </div>

    </div>

    <!-- Stock movements -->
    @if($purchase->stockMovements->isNotEmpty())

        <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-black/5">

            <h2 class="text-lg font-bold">
                Riwayat Stok Masuk
            </h2>

            <p class="mt-2 text-sm text-[#80685A]">
                Perubahan stok yang tercatat setelah pembelian diterima.
            </p>

            <div class="mt-5 overflow-x-auto">

                <table class="min-w-full divide-y divide-[#EEE5DD]">

                    <thead class="bg-[#F8F3ED]">

                        <tr>

                            <th class="px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#80685A]">
                                Bahan
                            </th>

                            <th class="px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#80685A]">
                                Jumlah
                            </th>

                            <th class="px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#80685A]">
                                Stok Sebelum
                            </th>

                            <th class="px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#80685A]">
                                Stok Sesudah
                            </th>

                            <th class="px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#80685A]">
                                Tanggal
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-[#EEE5DD]">

                        @foreach($purchase->stockMovements as $movement)

                            <tr>

                                <td class="px-4 py-4 font-semibold">
                                    {{ $movement->ingredient->nama_bahan ?? '-' }}
                                </td>

                                <td class="px-4 py-4">
                                    {{ number_format($movement->jumlah, 3, ',', '.') }}
                                    {{ $movement->satuan_dasar }}
                                </td>

                                <td class="px-4 py-4">
                                    {{ number_format($movement->stok_sebelum, 3, ',', '.') }}
                                    {{ $movement->satuan_dasar }}
                                </td>

                                <td class="px-4 py-4">
                                    {{ number_format($movement->stok_sesudah, 3, ',', '.') }}
                                    {{ $movement->satuan_dasar }}
                                </td>

                                <td class="whitespace-nowrap px-4 py-4">
                                    {{ $movement->created_at->format('d/m/Y H:i') }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    @endif

    <!-- Actions -->
    @if($purchase->isPending())

        <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-black/5">

            <h2 class="text-lg font-bold">
                Tindakan Pembelian
            </h2>

            <p class="mt-2 text-sm text-[#80685A]">
                Pembelian yang masih pending dapat diedit, diterima, atau dibatalkan.
            </p>

            <div class="mt-5 flex flex-wrap gap-3">

                <!-- Edit -->
                <a href="{{ route('manager.pembelian.edit', $purchase) }}"
                class="inline-flex items-center rounded-xl bg-[#E8D9CC] px-5 py-3 font-semibold text-[#6E402E] transition hover:bg-[#DCC8B7]">
                    Edit Pembelian
                </a>

                <!-- Receive -->
                <form method="POST"
                    action="{{ route('manager.pembelian.receive', $purchase) }}"
                    onsubmit="return confirm('Konfirmasi penerimaan seluruh bahan? Stok akan bertambah.')">

                    @csrf

                    <button type="submit"
                            class="rounded-xl bg-[#6E402E] px-5 py-3 font-semibold text-white transition hover:bg-[#543122]">
                        Konfirmasi Stok Masuk
                    </button>

                </form>

                <!-- Cancel -->
                <form method="POST"
                    action="{{ route('manager.pembelian.cancel', $purchase) }}"
                    onsubmit="return confirm('Batalkan pembelian ini?')">

                    @csrf

                    <button type="submit"
                            class="rounded-xl bg-red-600 px-5 py-3 font-semibold text-white transition hover:bg-red-700">
                        Batalkan Pembelian
                    </button>

                </form>

            </div>

        </div>

    @else

        <div class="mt-6 rounded-2xl border border-[#E8D9CC] bg-white p-6">

            <h2 class="font-bold">
                Transaksi tidak dapat diubah
            </h2>

            <p class="mt-2 text-sm text-[#80685A]">
                Pembelian ini sudah berstatus
                <span class="font-semibold">{{ ucfirst($purchase->status) }}</span>.
                Tindakan edit, penerimaan stok, dan pembatalan tidak tersedia.
            </p>

        </div>

    @endif

</div>

</body>
</html>
