<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-800">Dashboard Hafalan</h2>
                <p class="text-sm text-slate-500">
                    Selamat datang, {{ $user->name }}. Anda login sebagai {{ ucfirst($user->role) }}.
                </p>
            </div>
            <div class="flex gap-3">
                @if ($user->isAdmin() || $user->isPembina())
                    <a href="{{ route('setoran.create') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                        Input Setoran
                    </a>
                @endif
                <a href="{{ route('setoran.rekap') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    Lihat Rekap
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-flash-message />

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                <div class="rounded-2xl bg-slate-900 p-5 text-white shadow-lg">
                    <p class="text-sm text-slate-300">Total User</p>
                    <p class="mt-3 text-3xl font-semibold">{{ $stats['users'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm text-slate-500">Santri</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-800">{{ $stats['santri'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm text-slate-500">Pembina</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-800">{{ $stats['pembina'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm text-slate-500">Setoran</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-800">{{ $stats['setoran'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm text-slate-500">Jenis Hafalan</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-800">{{ $stats['jenis_hafalan'] }}</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1.3fr_0.7fr]">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <div class="mb-4 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-800">Setoran Terbaru</h3>
                            <p class="text-sm text-slate-500">Ringkasan hafalan terbaru yang masuk ke sistem.</p>
                        </div>
                        <a href="{{ route('setoran.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">Lihat semua</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-slate-50 text-left text-slate-500">
                                <tr>
                                    <th class="px-4 py-3">Tanggal</th>
                                    <th class="px-4 py-3">Santri</th>
                                    <th class="px-4 py-3">Jenis</th>
                                    <th class="px-4 py-3">Materi</th>
                                    <th class="px-4 py-3">Nilai</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($recentSetoran as $item)
                                    <tr class="text-slate-700">
                                        <td class="px-4 py-3">{{ $item->tanggal->format('d M Y') }}</td>
                                        <td class="px-4 py-3">{{ $item->santri->user->name }}</td>
                                        <td class="px-4 py-3">{{ $item->jenisHafalan?->nama ?? '-' }}</td>
                                        <td class="px-4 py-3">
                                            @if ($item->surah)
                                                {{ $item->surah }} ayat {{ $item->ayat_dari }}-{{ $item->ayat_sampai }}
                                            @else
                                                {{ $item->materi }}
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                                {{ $item->nilai }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada data setoran.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="rounded-2xl bg-emerald-50 p-6 shadow-sm ring-1 ring-emerald-100">
                    <h3 class="text-lg font-semibold text-emerald-900">Akses Cepat</h3>
                    <div class="mt-4 space-y-3 text-sm">
                        @if ($user->isAdmin())
                            <a href="{{ route('users.index') }}" class="block rounded-xl bg-white px-4 py-3 font-medium text-slate-700 shadow-sm ring-1 ring-slate-200">Manajemen User</a>
                            <a href="{{ route('santri.index') }}" class="block rounded-xl bg-white px-4 py-3 font-medium text-slate-700 shadow-sm ring-1 ring-slate-200">Kelola Santri</a>
                            <a href="{{ route('pembina.index') }}" class="block rounded-xl bg-white px-4 py-3 font-medium text-slate-700 shadow-sm ring-1 ring-slate-200">Kelola Pembina</a>
                            <a href="{{ route('jenis-hafalan.index') }}" class="block rounded-xl bg-white px-4 py-3 font-medium text-slate-700 shadow-sm ring-1 ring-slate-200">Kelola Jenis Hafalan</a>
                        @endif

                        @if ($user->isAdmin() || $user->isPembina())
                            <a href="{{ route('setoran.create') }}" class="block rounded-xl bg-white px-4 py-3 font-medium text-slate-700 shadow-sm ring-1 ring-slate-200">Form Input Setoran</a>
                            <a href="{{ route('setoran.index') }}" class="block rounded-xl bg-white px-4 py-3 font-medium text-slate-700 shadow-sm ring-1 ring-slate-200">Daftar Setoran</a>
                        @endif

                        <a href="{{ route('setoran.rekap') }}" class="block rounded-xl bg-slate-900 px-4 py-3 font-medium text-white shadow-sm">Rekap Hafalan per Tanggal</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
