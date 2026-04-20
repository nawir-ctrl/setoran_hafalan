<?php

namespace App\Http\Controllers;

use App\Models\Pembina;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PembinaController extends Controller
{
    public function index()
    {
        return view('admin.pembina.index', [
            'pembina' => Pembina::with('user')->latest()->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.pembina.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'nip' => ['required', 'string', 'max:50', 'unique:pembina,nip'],
            'no_hp' => ['required', 'string', 'max:30'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'email_verified_at' => now(),
                'password' => Hash::make($validated['password']),
                'role' => 'pembina',
            ]);

            Pembina::create([
                'user_id' => $user->id,
                'nip' => $validated['nip'],
                'no_hp' => $validated['no_hp'],
            ]);
        });

        return redirect()->route('pembina.index')->with('success', 'Data pembina berhasil ditambahkan.');
    }

    public function edit(Pembina $pembina)
    {
        $pembina->load('user');

        return view('admin.pembina.edit', compact('pembina'));
    }

    public function update(Request $request, Pembina $pembina)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$pembina->user_id],
            'password' => ['nullable', 'string', 'min:8'],
            'nip' => ['required', 'string', 'max:50', 'unique:pembina,nip,'.$pembina->id],
            'no_hp' => ['required', 'string', 'max:30'],
        ]);

        DB::transaction(function () use ($validated, $pembina) {
            $pembina->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            if (! empty($validated['password'])) {
                $pembina->user->update([
                    'password' => Hash::make($validated['password']),
                ]);
            }

            $pembina->update([
                'nip' => $validated['nip'],
                'no_hp' => $validated['no_hp'],
            ]);
        });

        return redirect()->route('pembina.index')->with('success', 'Data pembina berhasil diperbarui.');
    }

    public function destroy(Pembina $pembina)
    {
        $pembina->user()->delete();

        return redirect()->route('pembina.index')->with('success', 'Data pembina berhasil dihapus.');
    }
}
