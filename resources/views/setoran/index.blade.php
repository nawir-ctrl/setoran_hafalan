<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-slate-800">Riwayat Setoran</h2>
                <p class="text-sm text-slate-500">Daftar lengkap data hafalan yang sudah tersimpan.</p>
            </div>
            @if (auth()->user()->isAdmin() || auth()->user()->isPembina())
                <a href="{{ route('setoran.create') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Tambah Setoran</a>
            @endif
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-flash-message />

            <form method="GET" action="{{ route('setoran.index') }}" class="mb-6 grid gap-4 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200 md:grid-cols-4">
                <div>
                    <x-input-label for="tanggal" value="Tanggal" />
                    <x-text-input id="tanggal" name="tanggal" type="date" class="mt-1 block w-full" :value="$filters['tanggal'] ?? ''" />
                </div>
                <div>
                    <x-input-label for="santri_id" value="Santri" />
                    <select id="santri_id" name="santri_id" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">Semua santri</option>
                        @foreach ($santriList as $santri)
                            <option value="{{ $santri->id }}" @selected(($filters['santri_id'] ?? '') == $santri->id)>{{ $santri->user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="jenis_hafalan_id" value="Jenis Hafalan" />
                    <select id="jenis_hafalan_id" name="jenis_hafalan_id" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">Semua jenis</option>
                        @foreach ($jenisHafalanList as $jenis)
                            <option value="{{ $jenis->id }}" @selected(($filters['jenis_hafalan_id'] ?? '') == $jenis->id)>{{ $jenis->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="search" value="Cari" />
                    <x-text-input id="search" name="search" type="text" class="mt-1 block w-full" placeholder="Nama santri, surah, materi..." :value="$filters['search'] ?? ''" />
                </div>
                <div class="md:col-span-4 flex items-center gap-3">
                    <x-primary-button>Filter</x-primary-button>
                    <a href="{{ route('setoran.index') }}" class="text-sm text-slate-500 hover:text-slate-700">Reset</a>
                </div>
            </form>

            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-left text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Santri</th>
                            <th class="px-4 py-3">Pembina</th>
                            <th class="px-4 py-3">Jenis</th>
                            <th class="px-4 py-3">Materi</th>
                            <th class="px-4 py-3">Nilai</th>
                            @if (auth()->user()->isAdmin() || auth()->user()->isPembina())
                                <th class="px-4 py-3">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($setoran as $item)
                            <tr>
                                <td class="px-4 py-3 text-slate-600">{{ $item->tanggal->format('d M Y') }}</td>
                                <td class="px-4 py-3 font-medium text-slate-800">{{ $item->santri->user->name }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $item->pembina->user->name ?? 'Admin' }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $item->jenisHafalan?->nama ?? '-' }}</td>
                                <td class="px-4 py-3 text-slate-600">
                                    @if ($item->surah)
                                        {{ $item->surah }} ayat {{ $item->ayat_dari }}-{{ $item->ayat_sampai }}
                                    @else
                                        {{ $item->materi }}
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">{{ $item->nilai }}</span>
                                </td>
                                @if (auth()->user()->isAdmin() || auth()->user()->isPembina())
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('setoran.edit', $item) }}" class="text-emerald-700 hover:text-emerald-800">Edit</a>
                                            <form method="POST" action="{{ route('setoran.destroy', $item) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-700" onclick="return confirm('Hapus setoran ini?')">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isAdmin() || auth()->user()->isPembina() ? 7 : 6 }}" class="px-4 py-8 text-center text-slate-500">Belum ada data setoran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $setoran->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
