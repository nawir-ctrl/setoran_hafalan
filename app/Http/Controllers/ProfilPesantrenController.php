<?php

namespace App\Http\Controllers;

use App\Models\ProfilPesantren;
use Illuminate\Http\Request;

class ProfilPesantrenController extends Controller
{
    public function edit()
    {
        return view('admin.profil-pesantren.edit', [
            'profilPesantren' => ProfilPesantren::current(),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_pesantren' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'kota' => ['required', 'string', 'max:100'],
            'provinsi' => ['required', 'string', 'max:100'],
            'kode_pos' => ['nullable', 'string', 'max:20'],
            'telepon' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'nama_pimpinan' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        ProfilPesantren::current()->update($validated);

        return redirect()->route('profil-pesantren.edit')->with('success', 'Profil pesantren berhasil diperbarui.');
    }
}
