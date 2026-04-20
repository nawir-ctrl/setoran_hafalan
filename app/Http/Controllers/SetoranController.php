<?php

namespace App\Http\Controllers;

use App\Models\ProfilPesantren;
use App\Models\JenisHafalan;
use App\Models\Pembina;
use App\Models\Santri;
use App\Models\Setoran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SetoranController extends Controller
{
    public function index(Request $request)
    {
        $setoran = $this->applyFilters($request, $this->baseQuery())
            ->paginate(10)
            ->withQueryString();

        return view('setoran.index', [
            'setoran' => $setoran,
            'santriList' => Santri::with('user')->orderBy('kelas')->get(),
            'jenisHafalanList' => JenisHafalan::orderBy('nama')->get(),
            'filters' => $request->only(['tanggal', 'santri_id', 'jenis_hafalan_id', 'search']),
        ]);
    }

    public function create()
    {
        return view('setoran.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $this->validateSetoran($request);
        $pembina = $this->resolvePembina();

        Setoran::create($this->payloadFromValidated($validated, $pembina->id));

        return redirect()->route('setoran.index')->with('success', 'Setoran hafalan berhasil disimpan.');
    }

    public function edit(Setoran $setoran)
    {
        $this->authorizeAccessToSetoran($setoran);

        return view('setoran.edit', $this->formData([
            'setoran' => $setoran->load(['santri.user', 'jenisHafalan']),
        ]));
    }

    public function update(Request $request, Setoran $setoran)
    {
        $this->authorizeAccessToSetoran($setoran);
        $validated = $this->validateSetoran($request);

        $setoran->update($this->payloadFromValidated($validated, $setoran->pembina_id));

        return redirect()->route('setoran.index')->with('success', 'Setoran hafalan berhasil diperbarui.');
    }

    public function destroy(Setoran $setoran)
    {
        $this->authorizeAccessToSetoran($setoran);
        $setoran->delete();

        return redirect()->route('setoran.index')->with('success', 'Setoran hafalan berhasil dihapus.');
    }

    public function rekap(Request $request)
    {
        $rekap = $this->applyFilters($request, $this->baseQuery())
            ->get()
            ->groupBy(fn (Setoran $item) => $item->tanggal->format('Y-m-d'));

        return view('setoran.rekap', [
            'rekap' => $rekap,
            'santriList' => Santri::with('user')->orderBy('kelas')->get(),
            'jenisHafalanList' => JenisHafalan::orderBy('nama')->get(),
            'filters' => $request->only(['tanggal', 'santri_id', 'jenis_hafalan_id', 'search']),
        ]);
    }

    public function downloadRekapPdf(Request $request)
    {
        $setoran = $this->applyFilters($request, $this->baseQuery())->get();
        $rekap = $setoran->groupBy(fn (Setoran $item) => $item->tanggal->format('Y-m-d'));
        $profilPesantren = ProfilPesantren::current();
        $printedBy = Auth::user();

        $pdf = Pdf::loadView('setoran.rekap-pdf', [
            'rekap' => $rekap,
            'filters' => $request->only(['tanggal', 'santri_id', 'jenis_hafalan_id', 'search']),
            'profilPesantren' => $profilPesantren,
            'printedBy' => $printedBy,
            'printedAt' => now(),
        ])->setPaper('a4', 'portrait');

        $filename = 'rekap-hafalan-'.Str::slug($profilPesantren->nama_pesantren).'-'.now()->format('Ymd-His').'.pdf';

        return $pdf->download($filename);
    }

    protected function formData(array $extra = []): array
    {
        return array_merge([
            'santriList' => Santri::with('user')->orderBy('kelas')->get(),
            'jenisHafalanList' => JenisHafalan::orderByDesc('is_quran')->orderBy('nama')->get(),
            'surahList' => config('hafalan.surah'),
            'nilaiList' => config('hafalan.nilai'),
        ], $extra);
    }

    protected function validateSetoran(Request $request): array
    {
        $validated = $request->validate([
            'santri_id' => ['required', 'exists:santri,id'],
            'jenis_hafalan_id' => ['required', 'exists:jenis_hafalans,id'],
            'tanggal' => ['required', 'date'],
            'surah' => ['nullable', 'string', Rule::in(config('hafalan.surah'))],
            'ayat_dari' => ['nullable', 'integer', 'min:1'],
            'ayat_sampai' => ['nullable', 'integer', 'min:1'],
            'materi' => ['nullable', 'string', 'max:255'],
            'nilai' => ['required', Rule::in(config('hafalan.nilai'))],
            'keterangan' => ['nullable', 'string'],
        ]);

        $jenis = JenisHafalan::findOrFail($validated['jenis_hafalan_id']);

        if ($jenis->is_quran) {
            validator($validated, [
                'surah' => ['required', Rule::in(config('hafalan.surah'))],
                'ayat_dari' => ['required', 'integer', 'min:1'],
                'ayat_sampai' => ['required', 'integer', 'gte:ayat_dari'],
            ])->validate();
        } else {
            validator($validated, [
                'materi' => ['required', 'string', 'max:255'],
            ])->validate();
        }

        return $validated;
    }

    protected function baseQuery()
    {
        $query = Setoran::with(['santri.user', 'pembina.user', 'jenisHafalan'])
            ->latest('tanggal')
            ->latest();

        $user = Auth::user();

        if ($user->isSantri() && $user->santri) {
            $query->where('santri_id', $user->santri->id);
        }

        return $query;
    }

    protected function applyFilters(Request $request, $query)
    {
        return $query
            ->when($request->filled('tanggal'), fn ($q) => $q->whereDate('tanggal', $request->tanggal))
            ->when($request->filled('santri_id'), fn ($q) => $q->where('santri_id', $request->santri_id))
            ->when($request->filled('jenis_hafalan_id'), fn ($q) => $q->where('jenis_hafalan_id', $request->jenis_hafalan_id))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($inner) use ($search) {
                    $inner->where('surah', 'like', "%{$search}%")
                        ->orWhere('materi', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%")
                        ->orWhereHas('santri.user', fn ($santriQuery) => $santriQuery->where('name', 'like', "%{$search}%"));
                });
            });
    }

    protected function resolvePembina(): Pembina
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return Pembina::firstOrCreate(
                ['user_id' => $user->id],
                ['nip' => 'ADM-'.$user->id, 'no_hp' => '-']
            );
        }

        return Pembina::where('user_id', $user->id)->firstOrFail();
    }

    protected function payloadFromValidated(array $validated, int $pembinaId): array
    {
        $jenis = JenisHafalan::findOrFail($validated['jenis_hafalan_id']);

        return [
            'santri_id' => $validated['santri_id'],
            'pembina_id' => $pembinaId,
            'jenis_hafalan_id' => $validated['jenis_hafalan_id'],
            'tanggal' => $validated['tanggal'],
            'surah' => $jenis->is_quran ? $validated['surah'] : null,
            'ayat_dari' => $jenis->is_quran ? $validated['ayat_dari'] : null,
            'ayat_sampai' => $jenis->is_quran ? $validated['ayat_sampai'] : null,
            'materi' => $jenis->is_quran ? null : $validated['materi'],
            'nilai' => $validated['nilai'],
            'keterangan' => $validated['keterangan'] ?? null,
        ];
    }

    protected function authorizeAccessToSetoran(Setoran $setoran): void
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return;
        }

        $pembina = $user->pembina;

        abort_unless($pembina && $setoran->pembina_id === $pembina->id, 403);
    }
}
