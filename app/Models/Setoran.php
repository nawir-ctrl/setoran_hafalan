<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setoran extends Model
{
    use HasFactory;

    protected $table = 'setoran';

    protected $fillable = [
        'santri_id',
        'pembina_id',
        'jenis_hafalan_id',
        'tanggal',
        'surah',
        'ayat_dari',
        'ayat_sampai',
        'materi',
        'nilai',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function pembina()
    {
        return $this->belongsTo(Pembina::class);
    }

    public function jenisHafalan()
    {
        return $this->belongsTo(JenisHafalan::class);
    }
}
