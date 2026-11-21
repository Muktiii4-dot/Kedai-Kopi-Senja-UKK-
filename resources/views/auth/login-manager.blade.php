
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login Manager | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F8F3ED] font-sans">
    <main class="flex min-h-screen w-full flex-col md:flex-row">

        <section class="flex min-h-[220px] w-full items-center justify-center rounded-b-2xl border border-[#DEBBA5] bg-[#DEBBA5] px-6 py-10 md:min-h-screen md:w-[39%] md:rounded-r-2xl md:rounded-bl-none ms:py-0">
            <div class="flex flex-col items-center text-center">
                <div class="flex h-16 w-16 items-center justify-center rounded-xl border border-[#6E402E]/30 bg-[#F8F3ED]/50">
                    <img src="{{ asset('images/logo.png') }}" alt="logo" class="h-20 w-auto object-contain">
                </div>

                <h2 class="mt-3 text-base font-semibold text-[#4B3025]">Kedai Kopi Senja</h2>
            </div>
        </section>

        <section class="flex flex-1 items-center justify-center px-6 py-12 md:px-12">
            <div class="w-full max-w-[420px]">

                <div class="mb-7">
                    <h1 class="text-2xl font-bold tracking-tight text-[#6E402E]">Login Manager</h1>
                    <p class="mt-1 text-sm text-[#806E62]">Masuk untuk mengelola pesanan</p>
                </div>

                <form action="{{ route('login.manager.submit') }}" method="POST" class="space-y-5">
                    @csrf

                    <input type="hidden" name="tipe_login" value="manager">

                    {{-- EMAIL --}}
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#4B3025]">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan Email"
                            required
                            class="h-11 w-full rounded-lg border {{ $errors->has('email') ? 'border-red-500' : 'border-[#CBB4A3]' }} bg-white px-3 text-sm text-[#4B3025] outline-none transition placeholder:text-[#A99A90] focus:border-[#6E402E] focus:ring-2 focus:ring-[#6E402E]/15"
                        >

                        @error('email')
                            <p class="mt-2 text-xs font-medium text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- PASSWORD --}}
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#4B3025]">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Masukkan Password"
                            required
                            class="h-11 w-full rounded-lg border {{ $errors->has('password') ? 'border-red-500' : 'border-[#CBB4A3]' }} bg-white px-3 text-sm text-[#4B3025] outline-none transition placeholder:text-[#A99A90] focus:border-[#6E402E] focus:ring-2 focus:ring-[#6E402E]/15"
                        >

                        @error('password')
                            <p class="mt-2 text-xs font-medium text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="h-11 w-full rounded-lg bg-[#6E402E] text-sm font-semibold text-white transition hover:bg-[#593323] focus:outline-none focus:ring-2 focus:ring-[#6E402E]/30 focus:ring-offset-2 active:scale-[0.99]"
                    >
                        Login
                    </button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
