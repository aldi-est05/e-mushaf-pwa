<?php

namespace Database\Seeders;

use App\Models\Ayat;
use App\Models\Surah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class AyatSeeder extends Seeder
{
    public function run(): void
    {
        $surahs = Surah::whereBetween('nomor', [78, 114])
            ->orderBy('nomor')
            ->get();

        if ($surahs->count() !== 37) {
            throw new \RuntimeException(
                'Data surah Juz 30 belum lengkap. Seharusnya 37 surah.'
            );
        }

        DB::transaction(function () use ($surahs) {
            foreach ($surahs as $surah) {
                $this->command->info(
                    "Mengambil {$surah->nama_latin} ({$surah->nomor})..."
                );

                $arabicResponse = Http::timeout(60)
                    ->retry(3, 1000)
                    ->get(
                        "https://api.alquran.cloud/v1/surah/{$surah->nomor}/quran-uthmani"
                    );

                $translationResponse = Http::timeout(60)
                    ->retry(3, 1000)
                    ->get(
                        "https://api.alquran.cloud/v1/surah/{$surah->nomor}/id.indonesian"
                    );

                $arabicResponse->throw();
                $translationResponse->throw();

                $arabicAyahs = $arabicResponse->json('data.ayahs');
                $translationAyahs = $translationResponse->json('data.ayahs');

                if (
                    !is_array($arabicAyahs) ||
                    !is_array($translationAyahs) ||
                    count($arabicAyahs) !== $surah->jumlah_ayat ||
                    count($translationAyahs) !== $surah->jumlah_ayat
                ) {
                    throw new \RuntimeException(
                        "Data ayat {$surah->nama_latin} tidak sesuai."
                    );
                }

                foreach ($arabicAyahs as $index => $arabicAyah) {
                    $translationAyah = $translationAyahs[$index];

                    if (
                        $arabicAyah['numberInSurah'] !==
                        $translationAyah['numberInSurah']
                    ) {
                        throw new \RuntimeException(
                            "Nomor ayat tidak cocok pada {$surah->nama_latin}."
                        );
                    }

                    Ayat::updateOrCreate(
                        [
                            'surah_id' => $surah->id,
                            'nomor_ayat' => $arabicAyah['numberInSurah'],
                        ],
                        [
                            'teks_arab' => $arabicAyah['text'],
                            'teks_latin' => null,
                            'terjemahan' => $translationAyah['text'],
                        ]
                    );
                }

                $this->command->info(
                    "Selesai: {$surah->nama_latin} — "
                    . count($arabicAyahs) . ' ayat.'
                );
            }
        });

        $totalAyat = Ayat::whereHas('surah', function ($query) {
            $query->whereBetween('nomor', [78, 114]);
        })->count();

        $this->command->info(
            "Import selesai. Total ayat tersimpan: {$totalAyat}"
        );
    }
}
