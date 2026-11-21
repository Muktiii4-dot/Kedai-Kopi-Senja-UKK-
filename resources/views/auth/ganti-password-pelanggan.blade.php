<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Ganti Password | Kedai Kopi Senja</title>@vite(['resources/css/app.css', 'resources/js/app.js'])</head>
<body class="min-h-screen bg-ivory">
<div class="mx-auto flex min-h-screen max-w-md items-center px-5">
    <div class="w-full rounded-2xl border border-wood/70 bg-white/80 p-7">
        <h1 class="text-xl font-bold text-earthy">Ganti Password</h1>
        <p class="mt-2 text-xs text-earthy/65">Untuk keamanan akun, ganti password sementara sebelum melanjutkan.</p>
        @if ($errors->any())<div class="mt-4 rounded-lg bg-red-50 p-3 text-xs text-red-700">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('customer.password.update') }}" class="mt-5 space-y-4">
            @csrf
            <div><label class="mb-1 block text-xs font-semibold text-earthy">Password Saat Ini</label><input type="password" name="password_lama" required class="w-full rounded-lg border border-wood px-3 py-2.5 text-sm"></div>
            <div><label class="mb-1 block text-xs font-semibold text-earthy">Password Baru</label><input type="password" name="password_baru" minlength="8" required class="w-full rounded-lg border border-wood px-3 py-2.5 text-sm"></div>
            <div><label class="mb-1 block text-xs font-semibold text-earthy">Konfirmasi Password Baru</label><input type="password" name="password_baru_confirmation" minlength="8" required class="w-full rounded-lg border border-wood px-3 py-2.5 text-sm"></div>
            <button class="w-full rounded-lg bg-earthy px-4 py-3 text-sm font-semibold text-white">Simpan Password</button>
        </form>
    </div>
</div>
</body>
</html>