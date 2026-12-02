<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Surah extends Model
{
    protected $fillable = [
        'nomor',
        'nama_arab',
        'nama_latin',
        'arti',
        'jumlah_ayat',
        'tempat_turun',
    ];

    protected $casts = [
        'nomor' => 'integer',
        'jumlah_ayat' => 'integer',
    ];

    public function ayats(): HasMany
    {
        return $this->hasMany(Ayat::class);
    }
}