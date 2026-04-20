<?php

namespace Tests\Feature;

use App\Models\JenisHafalan;
use App\Models\Pembina;
use App\Models\ProfilPesantren;
use App\Models\Santri;
use App\Models\Setoran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SetoranPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_download_rekap_pdf(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $pembinaUser = User::factory()->create([
            'role' => 'pembina',
            'name' => 'Pembina PDF',
        ]);

        $santriUser = User::factory()->create([
            'role' => 'santri',
            'name' => 'Santri PDF',
        ]);

        $pembina = Pembina::create([
            'user_id' => $pembinaUser->id,
            'nip' => 'PDF-001',
            'no_hp' => '08123',
        ]);

        $santri = Santri::create([
            'user_id' => $santriUser->id,
            'nisn' => 'NISN-PDF',
            'kelas' => 'Tahfidz PDF',
        ]);

        $jenis = JenisHafalan::create([
            'nama' => 'Al-Qur\'an',
            'slug' => 'al-quran',
            'is_quran' => true,
        ]);

        ProfilPesantren::current()->update([
            'nama_pesantren' => 'Pesantren PDF',
            'alamat' => 'Jl. PDF',
            'kota' => 'Makassar',
            'provinsi' => 'Sulawesi Selatan',
        ]);

        Setoran::create([
            'santri_id' => $santri->id,
            'pembina_id' => $pembina->id,
            'jenis_hafalan_id' => $jenis->id,
            'tanggal' => now()->toDateString(),
            'surah' => 'Al-Fatihah',
            'ayat_dari' => 1,
            'ayat_sampai' => 7,
            'nilai' => 'A',
            'keterangan' => 'Siap cetak',
        ]);

        $response = $this->actingAs($admin)->get(route('setoran.rekap.pdf'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }
}
