@php($santri = $santri ?? null)

<div class="grid gap-4 md:grid-cols-2">
    <div>
        <x-input-label for="name" value="Nama Lengkap" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $santri->user->name ?? '')" required />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="email" value="Email Login" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $santri->user->email ?? '')" required />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="nisn" value="NISN" />
        <x-text-input id="nisn" name="nisn" type="text" class="mt-1 block w-full" :value="old('nisn', $santri->nisn ?? '')" required />
        <x-input-error :messages="$errors->get('nisn')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="kelas" value="Kelas" />
        <x-text-input id="kelas" name="kelas" type="text" class="mt-1 block w-full" :value="old('kelas', $santri->kelas ?? '')" required />
        <x-input-error :messages="$errors->get('kelas')" class="mt-2" />
    </div>
    <div class="md:col-span-2">
        <x-input-label for="password" :value="isset($santri) ? 'Password Baru (opsional)' : 'Password'" />
        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" :required="! isset($santri)" />
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>
</div>
