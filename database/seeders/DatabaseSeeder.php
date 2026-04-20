<?php

namespace Database\Seeders;

use App\Models\JenisHafalan;
use App\Models\Pembina;
use App\Models\ProfilPesantren;
use App\Models\Santri;
use App\Models\Setoran;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@hafalan.test'],
            [
                'name' => 'Admin Hafalan',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $pembinaUser = User::updateOrCreate(
            ['email' => 'pembina@hafalan.test'],
            [
                'name' => 'Pembina Utama',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'role' => 'pembina',
            ]
        );

        $santriUser = User::updateOrCreate(
            ['email' => 'santri@hafalan.test'],
            [
                'name' => 'Santri Contoh',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'role' => 'santri',
            ]
        );

        $pembina = Pembina::updateOrCreate(
            ['user_id' => $pembinaUser->id],
            ['nip' => '1988001', 'no_hp' => '081234567890']
        );

        ProfilPesantren::updateOrCreate(
            ['id' => 1],
            [
                'nama_pesantren' => 'Pesantren Tahfidz Contoh',
                'alamat' => 'Jl. Hafalan No. 1',
                'kota' => 'Makassar',
                'provinsi' => 'Sulawesi Selatan',
                'kode_pos' => '90111',
                'telepon' => '0411-123456',
                'email' => 'info@hafalan.test',
                'website' => 'https://hafalan.test',
                'nama_pimpinan' => 'K.H. Ahmad Hafidz',
                'deskripsi' => 'Lembaga pembinaan hafalan Al-Qur\'an dan hafalan pendukung.',
            ]
        );

        $santri = Santri::updateOrCreate(
            ['user_id' => $santriUser->id],
            ['nisn' => '20260001', 'kelas' => 'Tahfidz A']
        );

        $quran = JenisHafalan::updateOrCreate(
            ['slug' => 'al-quran'],
            ['nama' => 'Al-Qur\'an', 'is_quran' => true]
        );

        $doa = JenisHafalan::updateOrCreate(
            ['slug' => 'doa-harian'],
            ['nama' => 'Doa Harian', 'is_quran' => false]
        );

        Setoran::updateOrCreate(
            ['santri_id' => $santri->id, 'tanggal' => now()->toDateString(), 'jenis_hafalan_id' => $quran->id],
            [
                'pembina_id' => $pembina->id,
                'surah' => 'Al-Fatihah',
                'ayat_dari' => 1,
                'ayat_sampai' => 7,
                'materi' => null,
                'nilai' => 'A',
                'keterangan' => 'Lancar dan tajwid baik.',
            ]
        );

        Setoran::updateOrCreate(
            ['santri_id' => $santri->id, 'tanggal' => now()->subDay()->toDateString(), 'jenis_hafalan_id' => $doa->id],
            [
                'pembina_id' => $pembina->id,
                'surah' => null,
                'ayat_dari' => null,
                'ayat_sampai' => null,
                'materi' => 'Doa sebelum belajar',
                'nilai' => 'A',
                'keterangan' => 'Sudah hafal tanpa bantuan.',
            ]
        );
    }
}
