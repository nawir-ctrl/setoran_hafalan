@php($pembina = $pembina ?? null)

<div class="grid gap-4 md:grid-cols-2">
    <div>
        <x-input-label for="name" value="Nama Lengkap" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $pembina->user->name ?? '')" required />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="email" value="Email Login" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $pembina->user->email ?? '')" required />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="nip" value="NIP" />
        <x-text-input id="nip" name="nip" type="text" class="mt-1 block w-full" :value="old('nip', $pembina->nip ?? '')" required />
        <x-input-error :messages="$errors->get('nip')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="no_hp" value="No. HP" />
        <x-text-input id="no_hp" name="no_hp" type="text" class="mt-1 block w-full" :value="old('no_hp', $pembina->no_hp ?? '')" required />
        <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
    </div>
    <div class="md:col-span-2">
        <x-input-label for="password" :value="isset($pembina) ? 'Password Baru (opsional)' : 'Password'" />
        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" :required="! isset($pembina)" />
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>
</div>
