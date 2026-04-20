@php($setoran = $setoran ?? null)
@php($selectedJenis = old('jenis_hafalan_id', $setoran?->jenis_hafalan_id ?? ''))

<div
    x-data="{
        selectedJenis: @js((string) $selectedJenis),
        quranIds: {{ Js::from($jenisHafalanList->where('is_quran', true)->pluck('id')->values()) }},
        isQuran() {
            return this.quranIds.includes(Number(this.selectedJenis));
        }
    }"
    class="space-y-6"
>
    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <x-input-label for="tanggal" value="Tanggal Setoran" />
            <x-text-input id="tanggal" name="tanggal" type="date" class="mt-1 block w-full" :value="old('tanggal', isset($setoran) ? $setoran->tanggal->format('Y-m-d') : now()->format('Y-m-d'))" required />
            <x-input-error :messages="$errors->get('tanggal')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="santri_id" value="Santri" />
            <select id="santri_id" name="santri_id" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                <option value="">Pilih santri</option>
                @foreach ($santriList as $santri)
                    <option value="{{ $santri->id }}" @selected(old('santri_id', $setoran->santri_id ?? '') == $santri->id)>
                        {{ $santri->user->name }} - {{ $santri->kelas }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('santri_id')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="jenis_hafalan_id" value="Jenis Hafalan" />
            <select id="jenis_hafalan_id" name="jenis_hafalan_id" x-model="selectedJenis" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                <option value="">Pilih jenis hafalan</option>
                @foreach ($jenisHafalanList as $jenis)
                    <option value="{{ $jenis->id }}" @selected((string) $selectedJenis === (string) $jenis->id)>{{ $jenis->nama }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('jenis_hafalan_id')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="nilai" value="Nilai" />
            <select id="nilai" name="nilai" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                <option value="">Pilih nilai</option>
                @foreach ($nilaiList as $nilai)
                    <option value="{{ $nilai }}" @selected(old('nilai', $setoran->nilai ?? '') === $nilai)>{{ $nilai }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('nilai')" class="mt-2" />
        </div>
    </div>

    <div x-show="isQuran()" x-cloak class="grid gap-4 rounded-2xl bg-emerald-50 p-4 md:grid-cols-3">
        <div class="md:col-span-3">
            <x-input-label for="surah" value="Surah" />
            <select id="surah" name="surah" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                <option value="">Pilih surah</option>
                @foreach ($surahList as $surah)
                    <option value="{{ $surah }}" @selected(old('surah', $setoran->surah ?? '') === $surah)>{{ $surah }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('surah')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="ayat_dari" value="Ayat Dari" />
            <x-text-input id="ayat_dari" name="ayat_dari" type="number" min="1" class="mt-1 block w-full" :value="old('ayat_dari', $setoran->ayat_dari ?? '')" />
            <x-input-error :messages="$errors->get('ayat_dari')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="ayat_sampai" value="Ayat Sampai" />
            <x-text-input id="ayat_sampai" name="ayat_sampai" type="number" min="1" class="mt-1 block w-full" :value="old('ayat_sampai', $setoran->ayat_sampai ?? '')" />
            <x-input-error :messages="$errors->get('ayat_sampai')" class="mt-2" />
        </div>
    </div>

    <div x-show="!isQuran() && selectedJenis" x-cloak class="rounded-2xl bg-sky-50 p-4">
        <x-input-label for="materi" value="Materi Hafalan" />
        <x-text-input id="materi" name="materi" type="text" class="mt-1 block w-full" :value="old('materi', $setoran->materi ?? '')" />
        <p class="mt-2 text-xs text-slate-500">Contoh: doa harian, hadits pilihan, mahfudzat, atau materi hafalan lainnya.</p>
        <x-input-error :messages="$errors->get('materi')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="keterangan" value="Keterangan" />
        <textarea id="keterangan" name="keterangan" rows="4" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('keterangan', $setoran->keterangan ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
    </div>
</div>
