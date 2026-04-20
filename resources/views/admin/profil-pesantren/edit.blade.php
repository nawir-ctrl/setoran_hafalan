<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-slate-800">Profil Pesantren</h2>
            <p class="text-sm text-slate-500">Data ini dipakai sebagai identitas resmi pada dokumen PDF rekap hafalan.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <x-flash-message />

            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <form method="POST" action="{{ route('profil-pesantren.update') }}" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <x-input-label for="nama_pesantren" value="Nama Pesantren" />
                            <x-text-input id="nama_pesantren" name="nama_pesantren" type="text" class="mt-1 block w-full" :value="old('nama_pesantren', $profilPesantren->nama_pesantren)" required />
                            <x-input-error :messages="$errors->get('nama_pesantren')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="nama_pimpinan" value="Nama Pimpinan" />
                            <x-text-input id="nama_pimpinan" name="nama_pimpinan" type="text" class="mt-1 block w-full" :value="old('nama_pimpinan', $profilPesantren->nama_pimpinan)" />
                            <x-input-error :messages="$errors->get('nama_pimpinan')" class="mt-2" />
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="alamat" value="Alamat" />
                            <textarea id="alamat" name="alamat" rows="3" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>{{ old('alamat', $profilPesantren->alamat) }}</textarea>
                            <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="kota" value="Kota / Kabupaten" />
                            <x-text-input id="kota" name="kota" type="text" class="mt-1 block w-full" :value="old('kota', $profilPesantren->kota)" required />
                            <x-input-error :messages="$errors->get('kota')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="provinsi" value="Provinsi" />
                            <x-text-input id="provinsi" name="provinsi" type="text" class="mt-1 block w-full" :value="old('provinsi', $profilPesantren->provinsi)" required />
                            <x-input-error :messages="$errors->get('provinsi')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="kode_pos" value="Kode Pos" />
                            <x-text-input id="kode_pos" name="kode_pos" type="text" class="mt-1 block w-full" :value="old('kode_pos', $profilPesantren->kode_pos)" />
                            <x-input-error :messages="$errors->get('kode_pos')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="telepon" value="Telepon" />
                            <x-text-input id="telepon" name="telepon" type="text" class="mt-1 block w-full" :value="old('telepon', $profilPesantren->telepon)" />
                            <x-input-error :messages="$errors->get('telepon')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="email" value="Email" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $profilPesantren->email)" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="website" value="Website" />
                            <x-text-input id="website" name="website" type="text" class="mt-1 block w-full" :value="old('website', $profilPesantren->website)" />
                            <x-input-error :messages="$errors->get('website')" class="mt-2" />
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="deskripsi" value="Deskripsi Singkat" />
                            <textarea id="deskripsi" name="deskripsi" rows="4" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('deskripsi', $profilPesantren->deskripsi) }}</textarea>
                            <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Simpan Profil</x-primary-button>
                        <span class="text-sm text-slate-500">Perubahan ini otomatis dipakai di PDF rekap.</span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
