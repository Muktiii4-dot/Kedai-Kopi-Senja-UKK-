<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password Pelanggan | Kedai Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="flex h-screen w-full overflow-hidden">
    <x-sidebar-kasir />
    <main class="ml-64 flex min-h-screen min-w-0 flex-1 flex-col px-5 py-6 sm:px-7 lg:px-9">
        <div class="mb-5">
            <h1 class="text-2xl font-bold tracking-tight text-earthy">Reset Password Pelanggan</h1>
            <p class="mt-1 text-xs text-earthy/60">Buat password sementara untuk pelanggan yang membutuhkan bantuan masuk.</p>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
        @endif
        @if (session('temporary_password'))
            <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                <p class="font-semibold">Password sementara (tampilkan kepada pelanggan satu kali):</p>
                <p class="mt-1 select-all font-mono text-lg">{{ session('temporary_password') }}</p>
                <p class="mt-1 text-xs">Pelanggan wajib mengganti password setelah login.</p>
            </div>
        @endif

        <div class="mb-4 flex justify-end">
            <input id="customerSearch" type="search" placeholder="Cari nama atau nomor telepon..." class="w-full rounded-lg border border-wood bg-white px-3.5 py-2 text-xs text-earthy sm:w-80">
        </div>

        <section class="min-w-0 overflow-hidden rounded-xl border border-wood/70 bg-white/80 shadow-sm">
            <div class="custom-scrollbar overflow-x-auto">
                <table class="w-full min-w-[720px] border-collapse text-left">
                    <thead><tr class="border-b border-wood/60 bg-[#F3E9E1]">
                        <th class="px-5 py-3.5 text-[11px] font-bold text-earthy">Pelanggan</th>
                        <th class="px-5 py-3.5 text-[11px] font-bold text-earthy">No Telepon</th>
                        <th class="px-5 py-3.5 text-[11px] font-bold text-earthy">Status Password</th>
                        <th class="px-5 py-3.5 text-[11px] font-bold text-earthy">Aksi</th>
                    </tr></thead>
                    <tbody id="customerTable" class="divide-y divide-wood/40">
                        @forelse ($customers as $customer)
                            <tr data-search="{{ strtolower($customer->name.' '.$customer->no_hp) }}">
                                <td class="px-5 py-3.5 text-xs font-semibold text-earthy">{{ $customer->name }}</td>
                                <td class="px-5 py-3.5 text-xs text-earthy">{{ $customer->no_hp }}</td>
                                <td class="px-5 py-3.5 text-xs">
                                    @if ($customer->wajib_ganti_password)
                                        <span class="rounded-full bg-amber-100 px-2.5 py-1 text-[10px] font-semibold text-amber-800">Menunggu ganti password</span>
                                    @else
                                        <span class="rounded-full bg-green-100 px-2.5 py-1 text-[10px] font-semibold text-green-800">Aktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <form method="POST" action="{{ route('kasir.reset-password.customer', $customer) }}" onsubmit="return confirm('Buat password sementara baru untuk pelanggan ini?')">
                                        @csrf
                                        <button class="rounded-lg border border-wood bg-[#F3E9E1] px-3 py-2 text-[10px] font-semibold text-earthy hover:bg-wood/40">Reset Password</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-8 text-center text-xs text-earthy/60">Belum ada akun pelanggan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-wood/50 px-5 py-3 text-xs">{{ $customers->links() }}</div>
        </section>
    </main>
</div>
<script>
document.getElementById('customerSearch')?.addEventListener('input', function () {
    const keyword = this.value.toLowerCase();
    document.querySelectorAll('#customerTable tr[data-search]').forEach((row) => {
        row.hidden = !row.dataset.search.includes(keyword);
    });
});
</script>
</body>
</html>