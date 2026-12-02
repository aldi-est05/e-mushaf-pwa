<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('analyze:naba', function () {
    $surah = \App\Models\Surah::where('nomor', 78)->with('ayats')->first();
    if (!$surah) {
        $this->error('Surah 78 tidak ditemukan!');
        return;
    }
    
    $fathahDir = public_path('images/fathah');
    $files = scandir($fathahDir);
    $components = [];
    foreach ($files as $f) {
        if (str_ends_with($f, '.png') && $f !== 'HURUF HIJAIYAH.png') {
            $components[pathinfo($f, PATHINFO_FILENAME)] = $f;
        }
    }
    
    $this->info("Total komponen huruf fathah: " . count($components));
    $this->line("Daftar komponen: " . implode(', ', array_keys($components)));

    // Mari petakan karakter hijaiyah (dengan harakat atau murni)
    // Karakter Arab standar:
    $map = [
        'ا' => 'A.png',
        'أ' => 'A.png',
        'إ' => 'A.png',
        'آ' => 'A.png',
        'ء' => 'A.png',
        'ٱ' => 'A.png',
        'ب' => 'ba.png',
        'ت' => 'ta.png',
        'ة' => 'ta, marbutho.png',
        'ث' => 'tsa.png',
        'ج' => 'ja.png',
        'ح' => 'ha.png',
        'خ' => 'kho.png',
        'د' => 'da.png',
        'ذ' => 'dza.png',
        'ر' => 'ra.png',
        'ز' => 'za.png',
        'س' => 'sa.png',
        'ش' => 'sya.png',
        'ص' => 'sha.png',
        'ض' => 'dha.png',
        'ط' => 'tha.png',
        'ظ' => 'dzha.png',
        'ع' => "'a.png",
        'غ' => 'gha.png',
        'ف' => 'fa.png',
        'ق' => 'qo.png',
        'ك' => 'ka.png',
        'ل' => 'la.png',
        'م' => 'ma.png',
        'ن' => 'na.png',
        'ه' => 'ha.png',
        'و' => 'wa.png',
        'ي' => 'ya.png',
        'ى' => 'ya.png',
        'ئ' => 'ya.png',
        'ؤ' => 'wa.png',
    ];

    $usedComponents = [];
    $totalFathahOccurrences = 0;
    $totalLettersWithComponent = 0;
    $ayatBreakdown = [];

    // Fathah unicode: \x{064E}
    // Fathatan (tanwin fathah): \x{064B}
    // Dagger alif (fathah berdiri): \x{0670}

    foreach ($surah->ayats as $ayat) {
        $text = $ayat->teks_arab_murni;
        $ayatNum = $ayat->nomor_ayat;
        
        // Cari huruf yang diikuti fathah
        preg_match_all('/([\x{0621}-\x{064A}\x{0671}])([\x{064E}\x{064B}\x{0670}])?/u', $text, $matches, PREG_SET_ORDER);
        
        $ayatComponents = [];
        $ayatFathahOnly = [];
        
        foreach ($matches as $m) {
            $char = $m[1];
            $hasFathah = isset($m[2]) && in_array($m[2], ["\u{064E}", "\u{064B}", "\u{0670}"]);
            
            if (isset($map[$char])) {
                $comp = $map[$char];
                $usedComponents[$comp] = ($usedComponents[$comp] ?? 0) + 1;
                $totalLettersWithComponent++;
                $ayatComponents[] = $comp;
                
                if ($hasFathah) {
                    $ayatFathahOnly[] = $comp;
                    $totalFathahOccurrences++;
                }
            }
        }
        
        $ayatBreakdown[$ayatNum] = [
            'total_chars' => count($matches),
            'unique_components' => array_values(array_unique($ayatComponents)),
            'fathah_components' => array_values(array_unique($ayatFathahOnly)),
            'teks' => $text,
        ];
    }

    $this->info("SURAH AN-NABA' (Surah ke-78, 40 Ayat)");
    $this->info("Jumlah komponen unik fathah yang tersedia: " . count($components));
    $this->info("Jumlah komponen unik yang dapat digunakan di Surah An-Naba': " . count($usedComponents) . " dari " . count($components) . " komponen!");
    $this->info("Daftar komponen yang digunakan di Surah An-Naba':");
    foreach ($usedComponents as $comp => $count) {
        $this->line("- $comp : digunakan $count kali");
    }
    
    $this->info("\nContoh Ayat 1-5:");
    for ($i = 1; $i <= 5; $i++) {
        $ab = $ayatBreakdown[$i];
        $this->line("Ayat $i: " . $ab['teks']);
        $this->line("  Komponen huruf isyarat yang digunakan: " . implode(', ', $ab['unique_components']));
        $this->line("  Komponen dengan harakat fathah eksplisit: " . implode(', ', $ab['fathah_components']));
    }
});
