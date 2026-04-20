<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SantriController extends Controller
{
    public function index()
    {
        return view('admin.santri.index', [
            'santri' => Santri::with('user')->latest()->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.santri.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'nisn' => ['required', 'string', 'max:50', 'unique:santri,nisn'],
            'kelas' => ['required', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'email_verified_at' => now(),
                'password' => Hash::make($validated['password']),
                'role' => 'santri',
            ]);

            Santri::create([
                'user_id' => $user->id,
                'nisn' => $validated['nisn'],
                'kelas' => $validated['kelas'],
            ]);
        });

        return redirect()->route('santri.index')->with('success', 'Santri dan akun login berhasil dibuat.');
    }

    public function edit(Santri $santri)
    {
        $santri->load('user');

        return view('admin.santri.edit', compact('santri'));
    }

    public function update(Request $request, Santri $santri)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$santri->user_id],
            'password' => ['nullable', 'string', 'min:8'],
            'nisn' => ['required', 'string', 'max:50', 'unique:santri,nisn,'.$santri->id],
            'kelas' => ['required', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($validated, $santri) {
            $santri->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            if (! empty($validated['password'])) {
                $santri->user->update([
                    'password' => Hash::make($validated['password']),
                ]);
            }

            $santri->update([
                'nisn' => $validated['nisn'],
                'kelas' => $validated['kelas'],
            ]);
        });

        return redirect()->route('santri.index')->with('success', 'Data santri berhasil diperbarui.');
    }

    public function destroy(Santri $santri)
    {
        $santri->user()->delete();

        return redirect()->route('santri.index')->with('success', 'Data santri berhasil dihapus.');
    }
}
