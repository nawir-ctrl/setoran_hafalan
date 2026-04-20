<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class JenisHafalan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'slug',
        'is_quran',
    ];

    protected function casts(): array
    {
        return [
            'is_quran' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (JenisHafalan $jenisHafalan) {
            if (blank($jenisHafalan->slug)) {
                $jenisHafalan->slug = Str::slug($jenisHafalan->nama);
            }
        });
    }

    public function setoran()
    {
        return $this->hasMany(Setoran::class);
    }
}
