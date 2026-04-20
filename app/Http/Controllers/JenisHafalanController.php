<?php

namespace App\Http\Controllers;

use App\Models\JenisHafalan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JenisHafalanController extends Controller
{
    public function index()
    {
        return view('admin.jenis-hafalan.index', [
            'jenisHafalan' => JenisHafalan::latest()->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.jenis-hafalan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:jenis_hafalans,nama'],
            'is_quran' => ['nullable', 'boolean'],
        ]);

        JenisHafalan::create([
            'nama' => $validated['nama'],
            'slug' => Str::slug($validated['nama']),
            'is_quran' => $request->boolean('is_quran'),
        ]);

        return redirect()->route('jenis-hafalan.index')->with('success', 'Jenis hafalan berhasil ditambahkan.');
    }

    public function edit(JenisHafalan $jenis_hafalan)
    {
        return view('admin.jenis-hafalan.edit', [
            'jenisHafalan' => $jenis_hafalan,
        ]);
    }

    public function update(Request $request, JenisHafalan $jenis_hafalan)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:jenis_hafalans,nama,'.$jenis_hafalan->id],
            'is_quran' => ['nullable', 'boolean'],
        ]);

        $jenis_hafalan->update([
            'nama' => $validated['nama'],
            'slug' => Str::slug($validated['nama']),
            'is_quran' => $request->boolean('is_quran'),
        ]);

        return redirect()->route('jenis-hafalan.index')->with('success', 'Jenis hafalan berhasil diperbarui.');
    }

    public function destroy(JenisHafalan $jenis_hafalan)
    {
        if ($jenis_hafalan->setoran()->exists()) {
            return back()->with('error', 'Jenis hafalan tidak bisa dihapus karena sudah dipakai pada data setoran.');
        }

        $jenis_hafalan->delete();

        return redirect()->route('jenis-hafalan.index')->with('success', 'Jenis hafalan berhasil dihapus.');
    }
}
