<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilPesantren extends Model
{
    use HasFactory;

    protected $table = 'profil_pesantren';

    protected $fillable = [
        'nama_pesantren',
        'alamat',
        'kota',
        'provinsi',
        'kode_pos',
        'telepon',
        'email',
        'website',
        'nama_pimpinan',
        'deskripsi',
    ];

    public static function current(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            [
                'nama_pesantren' => 'Pesantren Tahfidz',
                'alamat' => 'Alamat pesantren belum diatur',
                'kota' => 'Kota',
                'provinsi' => 'Provinsi',
                'kode_pos' => null,
                'telepon' => null,
                'email' => null,
                'website' => null,
                'nama_pimpinan' => null,
                'deskripsi' => null,
            ]
        );
    }

    public function fullAddress(): string
    {
        return collect([$this->alamat, $this->kota, $this->provinsi, $this->kode_pos])
            ->filter()
            ->implode(', ');
    }
}
