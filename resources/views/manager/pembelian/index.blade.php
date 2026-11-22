
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pembelian - Kedai Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8F3ED] text-[#3B2A22]">

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    <!-- Header -->
    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-medium text-[#A17C66]">
                Manajemen Persediaan
            </p>
            <h1 class="mt-1 text-3xl font-bold">
                Daftar Pembelian
            </h1>
            <p class="mt-2 text-sm text-[#80685A]">
                Kelola pembelian bahan baku dan proses stok masuk.
            </p>
        </div>

        <a href="{{ route('manager.pembelian.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#6E402E] px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-[#543122]">
            <span>+</span>
            Tambah Pembelian
        </a>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="mt-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- Filter -->
    <div class="mt-8 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-black/5">

        <form method="GET"
            action="{{ route('manager.pembelian.index') }}"
            class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">

            <div>
                <label class="mb-2 block text-sm font-semibold">
                    Pencarian
                </label>

                <input type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Supplier atau ID..."
                        class="w-full rounded-xl border border-[#E5D8CE] px-4 py-3 outline-none transition focus:border-[#6E402E] focus:ring-2 focus:ring-[#6E402E]/10">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold">
                    Status
                </label>

                <select name="status"
                        class="w-full rounded-xl border border-[#E5D8CE] px-4 py-3 outline-none focus:border-[#6E402E] focus:ring-2 focus:ring-[#6E402E]/10">

                    <option value="">Semua status</option>

                    <option value="pending"
                        @selected(request('status') === 'pending')>
                        Pending
                    </option>

                    <option value="received"
                        @selected(request('status') === 'received')>
                        Received
                    </option>

                    <option value="cancelled"
                        @selected(request('status') === 'cancelled')>
                        Cancelled
                    </option>
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold">
                    Tanggal
                </label>

                <input type="date"
                        name="tanggal"
                        value="{{ request('tanggal') }}"
                        class="w-full rounded-xl border border-[#E5D8CE] px-4 py-3 outline-none focus:border-[#6E402E] focus:ring-2 focus:ring-[#6E402E]/10">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="flex-1 rounded-xl bg-[#6E402E] px-4 py-3 font-semibold text-white transition hover:bg-[#543122]">
                    Filter
                </button>

                <a href="{{ route('manager.pembelian.index') }}"
                    class="rounded-xl bg-[#E8D9CC] px-4 py-3 font-semibold text-[#6E402E] transition hover:bg-[#DCC8B7]">
                    Reset
                </a>
            </div>

        </form>

    </div>

    <!-- Table -->
    <div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-black/5">

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-[#EEE5DD]">

                <thead class="bg-[#F8F3ED]">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#80685A]">
                            ID
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#80685A]">
                            Tanggal
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#80685A]">
                            Supplier
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#80685A]">
                            Jumlah Item
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#80685A]">
                            Total
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#80685A]">
                            Status
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#80685A]">
                            Manager
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#80685A]">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#EEE5DD]">

                    @forelse($purchases as $purchase)

                        <tr class="transition hover:bg-[#FCFAF8]">

                            <td class="px-5 py-4 font-semibold">
                                #{{ $purchase->id }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-sm">
                                {{ $purchase->tanggal_pembelian->format('d/m/Y') }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $purchase->supplier_nama ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $purchase->details_count ?? $purchase->details->count() }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold">
                                Rp{{ number_format($purchase->total_pembelian, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">

                                @if($purchase->status === 'pending')
                                    <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                                        Pending
                                    </span>

                                @elseif($purchase->status === 'received')
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                        Received
                                    </span>

                                @elseif($purchase->status === 'cancelled')
                                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                                        Cancelled
                                    </span>

                                @else
                                    <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-800">
                                        {{ ucfirst($purchase->status) }}
                                    </span>
                                @endif

                            </td>

                            <td class="px-5 py-4">
                                {{ $purchase->manager->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4">

                                <a href="{{ route('manager.pembelian.show', $purchase) }}"
                                    class="inline-flex items-center rounded-lg bg-[#E8D9CC] px-3 py-2 text-sm font-semibold text-[#6E402E] transition hover:bg-[#DCC8B7]">
                                    Detail
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8"
                                class="px-5 py-12 text-center">

                                <div class="text-lg font-semibold text-[#6E402E]">
                                    Belum ada data pembelian
                                </div>

                                <p class="mt-2 text-sm text-[#80685A]">
                                    Data transaksi pembelian akan muncul di sini.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="border-t border-[#EEE5DD] px-5 py-4">
            {{ $purchases->links() }}
        </div>

    </div>

    <div class="mt-6">
        <a href="{{ route('manager.kelola-bahan') }}"
            class="text-sm font-semibold text-[#6E402E] transition hover:text-[#A17C66]">
            ← Kembali ke Kelola Bahan
        </a>
    </div>

</div>

</body>
</html>
