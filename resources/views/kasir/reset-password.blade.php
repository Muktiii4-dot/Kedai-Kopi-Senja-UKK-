
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password Pelanggan | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div
        class="flex h-screen w-full overflow-hidden"
        x-data="{ search: '' }"
    >
        <x-sidebar-kasir />

        <main class="flex-1 flex flex-col bg-ivory overflow-hidden px-7 py-6">

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
                <div>
                    <h1 class="text-xl font-bold text-earthy">
                        Reset Password Pelanggan
                    </h1>
                    <p class="mt-1 text-xs text-earthy/60">
                        Buat password sementara untuk pelanggan yang membutuhkan bantuan masuk.
                    </p>
                </div>

                <div class="relative w-full sm:w-72">
                    <input
                        type="search"
                        x-model="search"
                        placeholder="Cari nama atau nomor telepon..."
                        class="w-full px-3.5 py-2 text-sm bg-white/80 border border-wood rounded-lg text-earthy placeholder:text-earthy/45 focus:outline-none focus:border-earthy focus:ring-2 focus:ring-earthy/10 transition"
                    >
                </div>
            </div>

            {{-- Notifikasi Berhasil --}}
            @if (session('success'))
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-xs text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Password Sementara --}}
            @if (session('temporary_password'))
                <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-4 text-amber-900">
                    <div class="flex items-start gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-sm font-bold">
                            !
                        </div>

                        <div class="min-w-0">
                            <p class="text-xs font-bold">
                                Password sementara berhasil dibuat.
                            </p>

                            <p class="mt-1 text-[11px] text-amber-800">
                                Tampilkan password berikut kepada pelanggan. Password ini hanya ditampilkan satu kali.
                            </p>

                            <p class="mt-2 inline-block select-all rounded-lg border border-amber-200 bg-white px-3 py-2 font-mono text-lg font-bold tracking-wider">
                                {{ session('temporary_password') }}
                            </p>

                            <p class="mt-2 text-[11px] text-amber-800">
                                Pelanggan wajib mengganti password setelah berhasil login.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Tabel Pelanggan --}}
            <section class="flex-1 min-h-0 min-w-0 overflow-hidden rounded-xl border border-wood/70 bg-white/75 shadow-sm flex flex-col">

                <div class="flex-1 overflow-auto custom-scrollbar">
                    <table class="w-full min-w-[720px] text-left text-sm text-earthy">

                        <thead class="sticky top-0 z-10 bg-wood/40 text-xs text-earthy/70">
                            <tr>
                                <th class="px-5 py-4 font-semibold">No</th>
                                <th class="px-5 py-4 font-semibold">Pelanggan</th>
                                <th class="px-5 py-4 font-semibold">No. Telepon</th>
                                <th class="px-5 py-4 font-semibold">Status Password</th>
                                <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-wood/40">
                            @forelse ($customers as $customer)
                                <tr
                                    class="hover:bg-wood/10 transition"
                                    data-search="{{ strtolower($customer->name.' '.$customer->no_hp) }}"
                                    x-show="($el.dataset.search || '').includes(search.toLowerCase())"
                                >
                                    <td class="px-5 py-4 text-xs text-earthy/70">
                                        {{ $customers->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="text-xs font-bold text-earthy">
                                            {{ $customer->name }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4 text-xs text-earthy">
                                        {{ $customer->no_hp }}
                                    </td>

                                    <td class="px-5 py-4">
                                        @if ($customer->wajib_ganti_password)
                                            <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-[10px] font-semibold text-amber-800">
                                                Menunggu ganti password
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-[10px] font-semibold text-green-800">
                                                Aktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        <form
                                            method="POST"
                                            action="{{ route('kasir.reset-password.customer', $customer) }}"
                                            onsubmit="return confirm('Buat password sementara baru untuk pelanggan ini?')"
                                        >
                                            @csrf

                                            <button
                                                type="submit"
                                                class="inline-flex items-center justify-center rounded-lg border border-wood bg-[#F3E9E1] px-4 py-2 text-[11px] font-semibold text-earthy hover:bg-wood/40 transition cursor-pointer"
                                            >
                                                Reset Password
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center">
                                        <p class="text-sm font-semibold text-earthy">
                                            Belum ada akun pelanggan.
                                        </p>
                                        <p class="mt-1 text-xs text-earthy/55">
                                            Akun pelanggan akan ditampilkan di sini.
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
                        Menampilkan {{ $customers->firstItem() ?? 0 }}
                        sampai {{ $customers->lastItem() ?? 0 }}
                        dari {{ $customers->total() }} pelanggan
                    </p>

                    <div class="text-xs">
                        {{ $customers->links() }}
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
