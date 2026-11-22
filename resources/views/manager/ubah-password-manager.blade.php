
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Password | Kedai Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F3ED] text-[#6E402E]">
    <div class="flex h-screen w-full overflow-hidden">
        <x-sidebar-manager />

        <main class="flex min-h-screen min-w-0 flex-1 flex-col overflow-y-auto px-5 py-6 sm:px-7 lg:px-9">

            {{-- Header --}}
            <header class="mb-6">
                <h1 class="text-xl font-bold tracking-tight">Ubah Password</h1>
                <p class="mt-1 text-xs text-[#6E402E]/55">
                    Perbarui keamanan akun Manager Kedai Kopi Senja.
                </p>
            </header>

            <div class="mx-auto w-full max-w-3xl">

                {{-- Notifikasi sukses --}}
                @if (session('success'))
                    <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-xs text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Notifikasi error --}}
                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                        <p class="mb-2 font-semibold">Password gagal diperbarui.</p>
                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form --}}
                <section class="overflow-hidden rounded-xl border border-[#DEBBA5]/80 bg-white/75">
                    <div class="border-b border-[#DEBBA5]/60 px-5 py-4 sm:px-6">
                        <h2 class="text-xs font-bold">Informasi Password</h2>
                        <p class="mt-1 text-[10px] text-[#6E402E]/55">
                            Masukkan password lama dan password baru untuk memperbarui akun Manager.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('manager.password.update') }}" class="p-5 sm:p-6">
                        @csrf

                        <div class="mb-5">
                            <label for="password_lama" class="mb-2 block text-xs font-semibold">
                                Password Sekarang
                            </label>
                            <input
                                type="password"
                                id="password_lama"
                                name="password_lama"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password sekarang"
                                class="w-full rounded-lg border border-[#DEBBA5] bg-white px-4 py-3 text-xs text-[#6E402E] outline-none transition placeholder:text-[#6E402E]/40 focus:border-[#6E402E] focus:ring-2 focus:ring-[#6E402E]/10"
                            >
                            @error('password_lama')
                                <p class="mt-1.5 text-[10px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-5">
                            <label for="password_baru" class="mb-2 block text-xs font-semibold">
                                Password Baru
                            </label>
                            <input
                                type="password"
                                id="password_baru"
                                name="password_baru"
                                required
                                minlength="8"
                                autocomplete="new-password"
                                placeholder="Masukkan password baru"
                                class="w-full rounded-lg border border-[#DEBBA5] bg-white px-4 py-3 text-xs text-[#6E402E] outline-none transition placeholder:text-[#6E402E]/40 focus:border-[#6E402E] focus:ring-2 focus:ring-[#6E402E]/10"
                            >
                            <p class="mt-1.5 text-[10px] text-[#6E402E]/50">
                                Password baru minimal 8 karakter.
                            </p>
                            @error('password_baru')
                                <p class="mt-1.5 text-[10px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="password_baru_confirmation" class="mb-2 block text-xs font-semibold">
                                Konfirmasi Password Baru
                            </label>
                            <input
                                type="password"
                                id="password_baru_confirmation"
                                name="password_baru_confirmation"
                                required
                                minlength="8"
                                autocomplete="new-password"
                                placeholder="Masukkan kembali password baru"
                                class="w-full rounded-lg border border-[#DEBBA5] bg-white px-4 py-3 text-xs text-[#6E402E] outline-none transition placeholder:text-[#6E402E]/40 focus:border-[#6E402E] focus:ring-2 focus:ring-[#6E402E]/10"
                            >
                        </div>

                        <div class="flex flex-col-reverse gap-2 border-t border-[#DEBBA5]/50 pt-5 sm:flex-row sm:justify-end">
                            <button
                                type="reset"
                                class="rounded-lg border border-[#DEBBA5] bg-white px-5 py-2.5 text-xs font-semibold text-[#6E402E] transition hover:bg-[#DEBBA5]/20"
                            >
                                Batal
                            </button>

                            <button
                                type="submit"
                                class="rounded-lg bg-[#6E402E] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#543020] focus:outline-none focus:ring-2 focus:ring-[#6E402E]/30 focus:ring-offset-2"
                            >
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </section>
            </div>
        </main>
    </div>
</body>
</html>