<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-slate-800">Rekap Hafalan per Tanggal</h2>
                <p class="text-sm text-slate-500">Setoran dikelompokkan berdasarkan tanggal untuk memudahkan evaluasi harian.</p>
            </div>
            <a href="{{ route('setoran.rekap.pdf', request()->query()) }}" class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                Download PDF
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('setoran.rekap') }}" class="mb-6 grid gap-4 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200 md:grid-cols-4">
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
                    <a href="{{ route('setoran.rekap') }}" class="text-sm text-slate-500 hover:text-slate-700">Reset</a>
                </div>
            </form>

            <div class="space-y-6">
                @forelse ($rekap as $tanggal => $items)
                    <section class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                        <div class="border-b border-slate-100 bg-slate-50 px-6 py-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-slate-800">{{ \Illuminate\Support\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</h3>
                                    <p class="text-sm text-slate-500">{{ $items->count() }} setoran masuk</p>
                                </div>
                            </div>
                        </div>
                        <div class="divide-y divide-slate-100">
                            @foreach ($items as $item)
                                <div class="grid gap-4 px-6 py-4 md:grid-cols-[1.2fr_1fr_1fr_0.6fr]">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">{{ $item->santri->user->name }}</p>
                                        <p class="text-sm text-slate-500">{{ $item->santri->kelas }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-700">{{ $item->jenisHafalan?->nama ?? '-' }}</p>
                                        <p class="text-sm text-slate-500">
                                            @if ($item->surah)
                                                {{ $item->surah }} ayat {{ $item->ayat_dari }}-{{ $item->ayat_sampai }}
                                            @else
                                                {{ $item->materi }}
                                            @endif
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-700">Pembina</p>
                                        <p class="text-sm text-slate-500">{{ $item->pembina->user->name ?? 'Admin' }}</p>
                                        @if ($item->keterangan)
                                            <p class="mt-1 text-xs text-slate-400">{{ $item->keterangan }}</p>
                                        @endif
                                    </div>
                                    <div class="flex items-start md:justify-end">
                                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">{{ $item->nilai }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @empty
                    <div class="rounded-2xl bg-white px-6 py-12 text-center text-slate-500 shadow-sm ring-1 ring-slate-200">
                        Belum ada data hafalan untuk ditampilkan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
