
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Password | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="flex h-screen w-full overflow-hidden">

        <x-sidebar-kasir />

        <main class="flex-1 flex flex-col bg-ivory overflow-y-auto px-7 py-6">

            {{-- Header --}}
            <div class="mb-5">
                <h1 class="text-xl font-bold text-earthy">
                    Ubah Password
                </h1>

                <p class="mt-1 text-xs text-earthy/60">
                    Perbarui password akun Kasir untuk menjaga keamanan akun.
                </p>
            </div>

            {{-- Konten Form --}}
            <div class="flex flex-1 justify-center py-5">

                <div class="w-full max-w-2xl">

                    {{-- Notifikasi Berhasil --}}
                    @if (session('success'))
                        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-xs text-green-700">
                            <div class="flex items-center gap-2">
                                <span class="font-bold">✓</span>
                                <span>{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif

                    {{-- Notifikasi Error --}}
                    @if ($errors->any())
                        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                            <p class="mb-2 font-semibold">
                                Password gagal diperbarui. Periksa kembali data berikut:
                            </p>

                            <ul class="list-inside list-disc space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form Card --}}
                    <section class="overflow-hidden rounded-xl border border-wood/70 bg-white/75 shadow-sm">

                        <div class="border-b border-wood/50 bg-wood/20 px-5 py-4 sm:px-6">
                            <h2 class="text-sm font-bold text-earthy">
                                Informasi Password
                            </h2>

                            <p class="mt-1 text-xs text-earthy/60">
                                Masukkan password lama dan password baru untuk memperbarui akun Kasir.
                            </p>
                        </div>

                        <form
                            method="POST"
                            action="{{ route('kasir.password.update') }}"
                            class="p-5 sm:p-6"
                        >
                            @csrf

                            {{-- Password Lama --}}
                            <div class="mb-5">
                                <label
                                    for="password_lama"
                                    class="mb-2 block text-xs font-semibold text-earthy"
                                >
                                    Password Sekarang
                                </label>

                                <input
                                    type="password"
                                    id="password_lama"
                                    name="password_lama"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan password sekarang"
                                    class="w-full rounded-lg border border-wood bg-white/80 px-3.5 py-2.5 text-sm text-earthy placeholder:text-earthy/45 outline-none transition focus:border-earthy focus:ring-2 focus:ring-earthy/10"
                                >

                                @error('password_lama')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Password Baru --}}
                            <div class="mb-5">
                                <label
                                    for="password_baru"
                                    class="mb-2 block text-xs font-semibold text-earthy"
                                >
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
                                    class="w-full rounded-lg border border-wood bg-white/80 px-3.5 py-2.5 text-sm text-earthy placeholder:text-earthy/45 outline-none transition focus:border-earthy focus:ring-2 focus:ring-earthy/10"
                                >

                                <p class="mt-1.5 text-[11px] text-earthy/55">
                                    Password baru minimal 8 karakter.
                                </p>

                                @error('password_baru')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Konfirmasi Password --}}
                            <div class="mb-6">
                                <label
                                    for="password_baru_confirmation"
                                    class="mb-2 block text-xs font-semibold text-earthy"
                                >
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
                                    class="w-full rounded-lg border border-wood bg-white/80 px-3.5 py-2.5 text-sm text-earthy placeholder:text-earthy/45 outline-none transition focus:border-earthy focus:ring-2 focus:ring-earthy/10"
                                >

                                @error('password_baru_confirmation')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Tombol --}}
                            <div class="flex flex-col-reverse gap-2.5 border-t border-wood/50 pt-5 sm:flex-row sm:justify-end">

                                <button
                                    type="reset"
                                    class="rounded-lg border border-wood bg-white/70 px-5 py-2.5 text-xs font-semibold text-earthy transition hover:bg-wood/30 cursor-pointer"
                                >
                                    Batal
                                </button>

                                <button
                                    type="submit"
                                    class="rounded-lg border border-earthy bg-earthy px-5 py-2.5 text-xs font-semibold text-ivory transition hover:bg-[#543020] cursor-pointer"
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
