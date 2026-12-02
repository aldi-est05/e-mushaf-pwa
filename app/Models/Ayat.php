<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ayat extends Model
{
    protected $fillable = [
        'surah_id',
        'nomor_ayat',
        'teks_arab',
        'teks_latin',
        'terjemahan',
    ];

    protected $casts = [
        'nomor_ayat' => 'integer',
    ];

    public function surah(): BelongsTo
    {
        return $this->belongsTo(Surah::class);
    }

    /**
     * Teks arab ayat tanpa awalan bismillah (jika bukan Surah Al-Fatihah ayat 1).
     */
    public function getTeksArabMurniAttribute(): string
    {
        $text = $this->teks_arab;

        // Pada Surah Al-Fatihah (nomor 1), Bismillah adalah ayat ke-1 itu sendiri
        if ($this->surah?->nomor === 1 && $this->nomor_ayat === 1) {
            return $text;
        }

        if ($this->nomor_ayat === 1) {
            $prefixes = [
                "بِسْمِ ٱللَّهِ ٱلرَّحْمَٰنِ ٱلرَّحِيمِ ",
                "بِّسْمِ ٱللَّهِ ٱلرَّحْمَٰنِ ٱلرَّحِيمِ ",
                "بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ ",
                "بِسْمِ اللهِ الرَّحْمٰنِ الرَّحِيْمِ ",
            ];

            foreach ($prefixes as $prefix) {
                if (str_starts_with($text, $prefix)) {
                    return trim(substr($text, strlen($prefix)));
                }
            }
        }

        return $text;
    }
}