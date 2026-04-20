@php($jenisHafalan = $jenisHafalan ?? null)

<div class="space-y-4">
    <div>
        <x-input-label for="nama" value="Nama Jenis Hafalan" />
        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama', $jenisHafalan->nama ?? '')" required />
        <x-input-error :messages="$errors->get('nama')" class="mt-2" />
    </div>
    <label class="flex items-center gap-3 rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-700">
        <input type="checkbox" name="is_quran" value="1" class="rounded border-slate-300 text-emerald-600 shadow-sm focus:ring-emerald-500" @checked(old('is_quran', $jenisHafalan->is_quran ?? false))>
        Tandai sebagai hafalan Al-Qur'an agar memakai pilihan surah dan ayat.
    </label>
</div>
