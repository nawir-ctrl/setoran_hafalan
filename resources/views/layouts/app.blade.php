<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @php
            $routeName = request()->route()?->getName();
            $pageTitle = match (true) {
                request()->routeIs('dashboard') => 'Dashboard',
                request()->routeIs('users.*') => 'Manajemen Admin',
                request()->routeIs('santri.*') => 'Kelola Santri',
                request()->routeIs('pembina.*') => 'Kelola Pembina',
                request()->routeIs('jenis-hafalan.*') => 'Jenis Hafalan',
                request()->routeIs('profil-pesantren.*') => 'Profil Pesantren',
                request()->routeIs('setoran.create') => 'Input Setoran',
                request()->routeIs('setoran.edit') => 'Edit Setoran',
                request()->routeIs('setoran.index') => 'Riwayat Setoran',
                request()->routeIs('setoran.rekap') => 'Rekap Hafalan',
                request()->routeIs('profile.*') => 'Profil Akun',
                default => 'Setoran Hafalan',
            };
            $appTitle = 'Setoran Hafalan';
        @endphp
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $pageTitle }} | {{ $appTitle }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-slate-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
