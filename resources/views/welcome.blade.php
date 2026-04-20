<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Beranda | Setoran Hafalan</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gradient-to-br from-emerald-50 via-white to-sky-50 text-slate-900">
        <div class="mx-auto flex min-h-screen max-w-7xl flex-col justify-center px-6 py-10">
            <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
                <div>
                    <p class="inline-flex rounded-full bg-emerald-100 px-4 py-1 text-sm font-semibold text-emerald-700">Aplikasi Setoran Hafalan</p>
                    <h1 class="mt-6 max-w-3xl text-4xl font-bold tracking-tight text-slate-900 md:text-6xl">
                        Pantau hafalan santri dengan alur admin, pembina, dan santri yang rapi.
                    </h1>
                    <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                        Admin mengelola akun dan data master, pembina menginput perkembangan hafalan, dan santri melihat rekap hafalannya sendiri per tanggal.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ route('login') }}" class="rounded-xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-slate-800">Masuk ke aplikasi</a>
                        <a href="{{ route('register') }}" class="rounded-xl border border-slate-300 px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-white">Daftar akun santri</a>
                    </div>
                </div>

                <div class="rounded-[2rem] bg-slate-900 p-8 text-white shadow-2xl">
                    <h2 class="text-2xl font-semibold">Peran dalam sistem</h2>
                    <div class="mt-6 space-y-4">
                        <div class="rounded-2xl bg-white/10 p-4">
                            <p class="font-semibold">Admin</p>
                            <p class="mt-1 text-sm text-slate-200">Mengelola user, santri, pembina, jenis hafalan, dan melihat seluruh data setoran.</p>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-4">
                            <p class="font-semibold">Pembina</p>
                            <p class="mt-1 text-sm text-slate-200">Menginput setoran, memperbarui data hafalan, dan memantau perkembangan santri.</p>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-4">
                            <p class="font-semibold">Santri</p>
                            <p class="mt-1 text-sm text-slate-200">Melihat riwayat dan rekap hafalan pribadi secara mandiri.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
