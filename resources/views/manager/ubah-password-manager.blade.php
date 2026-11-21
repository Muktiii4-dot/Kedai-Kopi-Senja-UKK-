
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Password | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F3ED]">

    <div class="flex h-screen w-full overflow-hidden">

        {{-- Sidebar Manager --}}
        <x-sidebar-manager />

        <main class="flex min-h-screen min-w-0 flex-1 flex-col overflow-y-auto px-5 py-6 sm:px-7 lg:px-9">

            {{-- Header --}}
            <header class="mb-6">
                <h1 class="text-xl font-bold tracking-tight text-[#6E402E]">
                    Ubah Password
                </h1>
            </header>

            {{-- Konten Tengah --}}
            <div class="flex flex-1 justify-center py-6">

                {{-- Notifikasi dan Form --}}
                <div class="w-full max-w-3xl">

                    {{-- Notifikasi Berhasil --}}
                    @if (session('success'))
                        <div class="mb-5 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                            <span class="font-bold">✓</span>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    {{-- Notifikasi Error --}}
                    @if ($errors->any())
                        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            <p class="mb-1 font-semibold">
                                Password gagal diperbarui.
                            </p>

                            <ul class="list-inside list-disc space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form Card --}}
                    <section class="w-full rounded-2xl border border-[#DEBBA5]/70 bg-white p-5 shadow-sm sm:p-7">

                        <div class="mb-6 border-b border-[#DEBBA5]/50 pb-4">
                            <h2 class="text-base font-bold text-[#6E402E]">
                                Informasi Password
                            </h2>

                            <p class="mt-1 text-xs text-[#8B7770]">
                                Masukkan password lama dan password baru untuk memperbarui akun Manager.
                            </p>
                        </div>

                        <form method="POST" action="{{ route('manager.password.update') }}">
                            @csrf

                            {{-- Password Lama --}}
                            <div class="mb-5">
                                <label for="password_lama"
                                    class="mb-2 block text-sm font-semibold text-[#6E402E]">
                                    Password Sekarang
                                </label>

                                <input
                                    type="password"
                                    id="password_lama"
                                    name="password_lama"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan password sekarang"
                                    class="w-full rounded-xl border border-[#DEBBA5] bg-[#FFFCF9] px-4 py-3 text-sm text-[#6E402E] outline-none transition placeholder:text-[#A9958B] focus:border-[#6E402E] focus:ring-2 focus:ring-[#6E402E]/10"
                                >

                                @error('password_lama')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Password Baru --}}
                            <div class="mb-5">
                                <label for="password_baru"
                                    class="mb-2 block text-sm font-semibold text-[#6E402E]">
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
                                    class="w-full rounded-xl border border-[#DEBBA5] bg-[#FFFCF9] px-4 py-3 text-sm text-[#6E402E] outline-none transition placeholder:text-[#A9958B] focus:border-[#6E402E] focus:ring-2 focus:ring-[#6E402E]/10"
                                >

                                <p class="mt-1.5 text-xs text-[#8B7770]">
                                    Password baru minimal 8 karakter.
                                </p>

                                @error('password_baru')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Konfirmasi Password --}}
                            <div class="mb-7">
                                <label for="password_baru_confirmation"
                                    class="mb-2 block text-sm font-semibold text-[#6E402E]">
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
                                    class="w-full rounded-xl border border-[#DEBBA5] bg-[#FFFCF9] px-4 py-3 text-sm text-[#6E402E] outline-none transition placeholder:text-[#A9958B] focus:border-[#6E402E] focus:ring-2 focus:ring-[#6E402E]/10"
                                >
                            </div>

                            {{-- Tombol --}}
                            <div class="flex flex-col-reverse gap-3 border-t border-[#DEBBA5]/50 pt-5 sm:flex-row sm:justify-end">

                                <button
                                    type="reset"
                                    class="rounded-xl border border-[#DEBBA5] bg-[#F8F3ED] px-5 py-3 text-sm font-semibold text-[#6E402E] transition hover:bg-[#DEBBA5]/40"
                                >
                                    Batal
                                </button>

                                <button
                                    type="submit"
                                    class="rounded-xl bg-[#6E402E] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#593323] focus:outline-none focus:ring-2 focus:ring-[#6E402E]/30 focus:ring-offset-2"
                                >
                                    Simpan Perubahan
                                </button>

                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </main>
    </div>

</body>
</html>
