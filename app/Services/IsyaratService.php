<?php

namespace App\Services;

class IsyaratService
{
    /**
     * Peta karakter huruf hijaiyah ke aset gambar isyarat fathah di public/images/fathah/
     */
    public static function getCharacterMap(): array
    {
        return [
            // Alif & Hamzah (Jempol ke atas)
            'ا' => ['file' => 'a.png', 'nama' => 'Alif', 'latin' => 'A', 'arab' => 'اَ'],
            'أ' => ['file' => 'a.png', 'nama' => 'Alif / Hamzah', 'latin' => 'A', 'arab' => 'أَ'],
            'إ' => ['file' => 'a.png', 'nama' => 'Alif / Hamzah', 'latin' => 'A', 'arab' => 'إَ'],
            'آ' => ['file' => 'a.png', 'nama' => 'Alif Madd', 'latin' => 'Aa', 'arab' => 'آ'],
            'ء' => ['file' => 'a.png', 'nama' => 'Hamzah', 'latin' => 'A', 'arab' => 'ءَ'],
            'ٱ' => ['file' => 'a.png', 'nama' => 'Alif Washal', 'latin' => 'A', 'arab' => 'ٱ'],

            // Ba (Telunjuk ke atas)
            'ب' => ['file' => 'ba.png', 'nama' => 'Ba', 'latin' => 'Ba', 'arab' => 'بَ'],

            // Ta (Dua jari ke atas)
            'ت' => ['file' => 'ta.png', 'nama' => 'Ta', 'latin' => 'Ta', 'arab' => 'تَ'],

            // Ta Marbuthah (Dua jari menyilang)
            'ة' => ['file' => 'ta, marbutho.png', 'nama' => 'Ta Marbuthah', 'latin' => 'Ta', 'arab' => 'ةَ'],

            // Tsa (Tiga jari ke atas)
            'ث' => ['file' => 'tsa.png', 'nama' => 'Tsa', 'latin' => 'Tsa', 'arab' => 'ثَ'],

            // Jim (4 jari membentuk C)
            'ج' => ['file' => 'ja.png', 'nama' => 'Jim', 'latin' => 'Ja', 'arab' => 'جَ'],

            // Ha (Cangkir ke samping)
            'ح' => ['file' => 'ha.png', 'nama' => 'Ha', 'latin' => 'Ha', 'arab' => 'حَ'],

            // Kha / Kho (Telunjuk ditekuk)
            'خ' => ['file' => 'kho.png', 'nama' => 'Kha', 'latin' => 'Kha', 'arab' => 'خَ'],

            // Dal (Telunjuk & jempol horizontal)
            'د' => ['file' => 'da.png', 'nama' => 'Dal', 'latin' => 'Da', 'arab' => 'دَ'],

            // Dzal (Telunjuk & jempol agak terbuka)
            'ذ' => ['file' => 'dza.png', 'nama' => 'Dzal', 'latin' => 'Dza', 'arab' => 'ذَ'],

            // Ra (Telunjuk melengkung ke bawah)
            'ر' => ['file' => 'ra.png', 'nama' => 'Ra', 'latin' => 'Ra', 'arab' => 'رَ'],

            // Zai / Zay (Dua jari menyilang miring)
            'ز' => ['file' => 'za.png', 'nama' => 'Zai', 'latin' => 'Za', 'arab' => 'زَ'],

            // Sin (4 jari rapat tegak)
            'س' => ['file' => 'sa.png', 'nama' => 'Sin', 'latin' => 'Sa', 'arab' => 'سَ'],

            // Syin (4 jari terbuka melebar)
            'ش' => ['file' => 'sya.png', 'nama' => 'Syin', 'latin' => 'Sya', 'arab' => 'شَ'],

            // Shad (Kepalan tangan tertutup)
            'ص' => ['file' => 'sho.png', 'nama' => 'Shad', 'latin' => 'Sha', 'arab' => 'صَ'],

            // Dhad (Kepalan tangan jempol keluar)
            'ض' => ['file' => 'dho.png', 'nama' => 'Dhad', 'latin' => 'Dha', 'arab' => 'ضَ'],

            // Tha (Telunjuk tegak, jempol melingkar)
            'ط' => ['file' => 'tho.png', 'nama' => 'Tha', 'latin' => 'Tha', 'arab' => 'طَ'],

            // Zha / Dzha (Telunjuk & kelingking ke samping)
            'ظ' => ['file' => 'dzho.png', 'nama' => 'Zha', 'latin' => 'Zha', 'arab' => 'ظَ'],

            // 'Ain (Dua jari mendatar ke samping)
            'ع' => ['file' => "'a.png", 'nama' => "'Ain", 'latin' => "'A", 'arab' => 'عَ'],

            // Ghain (Dua jari mendatar jempol terbuka)
            'غ' => ['file' => 'gha.png', 'nama' => 'Ghain', 'latin' => 'Gha', 'arab' => 'غَ'],

            // Fa (Jari telunjuk & jempol melingkar)
            'ف' => ['file' => 'fa.png', 'nama' => 'Fa', 'latin' => 'Fa', 'arab' => 'فَ'],

            // Qaf (Dua jari melengkung ke atas)
            'ق' => ['file' => 'qo.png', 'nama' => 'Qaf', 'latin' => 'Qa / Qo', 'arab' => 'قَ'],

            // Kaf (Empat jari tegak jempol melipat di depan)
            'ك' => ['file' => 'ka.png', 'nama' => 'Kaf', 'latin' => 'Ka', 'arab' => 'كَ'],

            // Lam (Bentuk huruf L dengan jempol dan telunjuk)
            'ل' => ['file' => 'la.png', 'nama' => 'Lam', 'latin' => 'La', 'arab' => 'لَ'],

            // Mim (Kelingking ke bawah / tangan menggantung)
            'م' => ['file' => 'ma.png', 'nama' => 'Mim', 'latin' => 'Ma', 'arab' => 'مَ'],

            // Nun (Kelingking & jempol ke atas membentuk cekungan)
            'ن' => ['file' => 'na.png', 'nama' => 'Nun', 'latin' => 'Na', 'arab' => 'نَ'],

            // Waw (Kepalan tangan menghadap ke bawah)
            'و' => ['file' => 'wa.png', 'nama' => 'Waw', 'latin' => 'Wa', 'arab' => 'وَ'],
            'ؤ' => ['file' => 'wa.png', 'nama' => 'Waw Hamzah', 'latin' => 'Wa', 'arab' => 'ؤَ'],

            // Ha (Ha simpul / Ha besar)
            'ه' => ['file' => 'ha.png', 'nama' => 'Ha', 'latin' => 'Ha', 'arab' => 'هَ'],

            // Ya & Alif Maqshurah (Jempol & kelingking terbuka / Shaka)
            'ي' => ['file' => 'ya.png', 'nama' => 'Ya', 'latin' => 'Ya', 'arab' => 'يَ'],
            'ى' => ['file' => 'ya.png', 'nama' => 'Alif Maqshurah', 'latin' => 'Ya', 'arab' => 'ى'],
            'ئ' => ['file' => 'ya.png', 'nama' => 'Ya Hamzah', 'latin' => 'Ya', 'arab' => 'ئَ'],
        ];
    }

    /**
     * Ekstrak huruf unik berisyarat dari teks arab ayat.
     */
    public static function extractUniqueIsyarat(string $arabicText, int $limit = 10): array
    {
        $map = self::getCharacterMap();
        $cleaned = preg_replace('/[\x{064B}-\x{065F}\x{0670}\x{06D6}-\x{06ED}\s\d\(\)\[\]،۔]/u', '', $arabicText);
        $chars = mb_str_split($cleaned);

        $results = [];
        $seenFiles = [];

        foreach ($chars as $char) {
            if (isset($map[$char])) {
                $item = $map[$char];
                $file = $item['file'];
                if (!isset($seenFiles[$file])) {
                    $seenFiles[$file] = true;
                    $results[] = [
                        'char' => $char,
                        'file' => $file,
                        'image_url' => asset('images/fathah/' . $file),
                        'nama' => $item['nama'],
                        'latin' => $item['latin'],
                        'arab' => $item['arab'],
                    ];

                    if (count($results) >= $limit) {
                        break;
                    }
                }
            }
        }

        return $results;
    }
}
