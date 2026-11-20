<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan | Kedai Kopi Senja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="flex h-screen w-full overflow-hidden">

    <x-sidebar-kasir />

    <main class="ml-64 flex min-h-screen min-w-0 flex-1 flex-col px-7 py-6 lg:px-9">
        <header class="mb-7">
            <h1 class="text-xl font-bold tracking-tight text-earthy">Pengaturan</h1>
        </header>

        <div class="flex flex-col gap-7 lg:flex-row lg:gap-9">
            <aside class="w-full shrink-0 lg:w-52">
                <nav class="space-y-1">
                    <button type="button" data-tab="profile" class="settings-tab w-full rounded-lg px-3.5 py-2.5 text-left text-xs font-medium text-earthy/75 transition hover:bg-wood/25">
                        Profile Akun
                    </button>

                    <button type="button" data-tab="password" class="settings-tab w-full rounded-lg px-3.5 py-2.5 text-left text-xs font-medium text-earthy/75 transition hover:bg-wood/25">
                        Ubah Password
                    </button>
                </nav>
            </aside>
        </div>
    </main>

    </div>
</body>
</html>