<?php

namespace App\Http\Controllers;

use App\Models\Ayat;
use App\Models\Surah;
use App\Models\UserAyatProgress;
use App\Models\ReadingHistory;
use Illuminate\Support\Facades\Auth;

class MurojaahDashboardController extends Controller
{
    /**
     * Ringkasan progres untuk dashboard utama.
     */
    public function home()
    {
        $userId = Auth::id();

        $totalAyat = Ayat::count();
        $totalHafal = 0;
        $persentaseTotal = 0;
        $progresSurah = collect();
        $surahTerakhirDibaca = null;

        if (Auth::check()) {
            // Total ayat yang sudah ditandai hafal.
            $totalHafal = UserAyatProgress::where('user_id', $userId)
                ->where('is_memorized', true)
                ->count();

            $persentaseTotal = $totalAyat > 0
                ? (int) round(($totalHafal / $totalAyat) * 100)
                : 0;

            // Ambil riwayat bacaan terakhir lengkap dengan surah.
            $riwayatTerakhir = ReadingHistory::with('surah')
                ->where('user_id', $userId)
                ->orderByDesc('last_read_at')
                ->orderByDesc('id')
                ->first();

            $surahTerakhirDibaca = $riwayatTerakhir?->surah;

            // Pastikan nomor ayat terakhir mencerminkan titik tertinggi hafalan user di surah ini
            if ($surahTerakhirDibaca && $riwayatTerakhir) {
                $ayatTerakhirHafal = UserAyatProgress::query()
                    ->join('ayats', 'user_ayat_progress.ayat_id', '=', 'ayats.id')
                    ->where('user_ayat_progress.user_id', $userId)
                    ->where('user_ayat_progress.is_memorized', true)
                    ->where('ayats.surah_id', $surahTerakhirDibaca->id)
                    ->orderByDesc('ayats.nomor_ayat')
                    ->value('ayats.nomor_ayat');

                if ($ayatTerakhirHafal && (!$riwayatTerakhir->last_ayat_number || $riwayatTerakhir->last_ayat_number < $ayatTerakhirHafal)) {
                    $riwayatTerakhir->last_ayat_number = $ayatTerakhirHafal;
                    $riwayatTerakhir->save();
                }
            }

            // Ambil daftar riwayat bacaan terbaru (sampai 5 riwayat)
            $riwayatList = ReadingHistory::with('surah')
                ->where('user_id', $userId)
                ->orderByDesc('last_read_at')
                ->limit(5)
                ->get();

            // Ambil seluruh surah untuk menghitung progres masing-masing.
            $surahs = Surah::orderBy('nomor')->get();

            $progresHafalan = UserAyatProgress::query()
                ->join(
                    'ayats',
                    'user_ayat_progress.ayat_id',
                    '=',
                    'ayats.id'
                )
                ->where('user_ayat_progress.user_id', $userId)
                ->where('user_ayat_progress.is_memorized', true)
                ->selectRaw('ayats.surah_id, COUNT(*) as total_hafal')
                ->groupBy('ayats.surah_id')
                ->pluck('total_hafal', 'surah_id');

            $progresSurah = $surahs->map(function ($surah) use ($progresHafalan) {
                $surah->total_hafal = (int) (
                    $progresHafalan[$surah->id] ?? 0
                );

                $surah->persentase_hafal = $surah->jumlah_ayat > 0
                    ? (int) round(
                        ($surah->total_hafal / $surah->jumlah_ayat) * 100
                    )
                    : 0;

                return $surah;
            });
        } else {
            $riwayatTerakhir = null;
            $riwayatList = collect();
        }

        $surahDefault = Surah::orderBy('nomor')->first();

        return view('home', compact(
            'totalAyat',
            'totalHafal',
            'persentaseTotal',
            'progresSurah',
            'surahTerakhirDibaca',
            'riwayatTerakhir',
            'riwayatList',
            'surahDefault'
        ));
    }

    /**
     * Pusat sesi latihan Muroja'ah (Type 2 Al-Qur'an Isyarat).
     */
    public function index()
    {
        $userId = Auth::id();

        $totalAyat = Ayat::count();

        $totalHafal = $userId
            ? UserAyatProgress::where('user_id', $userId)
                ->where('is_memorized', true)
                ->count()
            : 0;

        $persentaseTotal = $totalAyat > 0
            ? (int) round(($totalHafal / $totalAyat) * 100)
            : 0;

        $surahs = Surah::orderBy('nomor')->get();

        $progresPerSurah = $userId
            ? UserAyatProgress::query()
                ->join(
                    'ayats',
                    'user_ayat_progress.ayat_id',
                    '=',
                    'ayats.id'
                )
                ->where('user_ayat_progress.user_id', $userId)
                ->where('user_ayat_progress.is_memorized', true)
                ->selectRaw('ayats.surah_id, COUNT(*) as total_hafal')
                ->groupBy('ayats.surah_id')
                ->pluck('total_hafal', 'surah_id')
            : collect();

        $riwayatTerakhir = $userId
            ? ReadingHistory::with('surah')
                ->where('user_id', $userId)
                ->orderByDesc('last_read_at')
                ->first()
            : null;

        return view('murojaah.index', compact(
            'totalAyat',
            'totalHafal',
            'persentaseTotal',
            'surahs',
            'progresPerSurah',
            'riwayatTerakhir'
        ));
    }

    /**
     * Laporan & Statistik Progres Hafalan (Monitoring Capaian).
     */
    public function progres()
    {
        $userId = Auth::id();

        $totalAyat = Ayat::count();

        $totalHafal = $userId
            ? UserAyatProgress::where('user_id', $userId)
                ->where('is_memorized', true)
                ->count()
            : 0;

        $persentaseTotal = $totalAyat > 0
            ? (int) round(($totalHafal / $totalAyat) * 100)
            : 0;

        $surahs = Surah::orderBy('nomor')->get();

        $progresPerSurah = $userId
            ? UserAyatProgress::query()
                ->join(
                    'ayats',
                    'user_ayat_progress.ayat_id',
                    '=',
                    'ayats.id'
                )
                ->where('user_ayat_progress.user_id', $userId)
                ->where('user_ayat_progress.is_memorized', true)
                ->selectRaw('ayats.surah_id, COUNT(*) as total_hafal')
                ->groupBy('ayats.surah_id')
                ->pluck('total_hafal', 'surah_id')
            : collect();

        $surahsWithStats = $surahs->map(function ($surah) use ($progresPerSurah) {
            $hafal = (int) ($progresPerSurah[$surah->id] ?? 0);
            $jumlah = (int) $surah->jumlah_ayat;
            $persen = $jumlah > 0 ? (int) round(($hafal / $jumlah) * 100) : 0;

            $surah->total_hafal = $hafal;
            $surah->persentase = $persen;
            $surah->status = $persen === 100 ? 'selesai' : ($persen > 0 ? 'sedang' : 'belum');

            return $surah;
        });

        $totalSelesai = $surahsWithStats->where('status', 'selesai')->count();
        $totalSedang = $surahsWithStats->where('status', 'sedang')->count();
        $totalBelum = $surahsWithStats->where('status', 'belum')->count();

        $levelHafalan = 'Pemula';
        if ($persentaseTotal >= 100) {
            $levelHafalan = 'Khatam Juz 30 (Mumtaz)';
        } elseif ($persentaseTotal >= 75) {
            $levelHafalan = 'Tingkat Mahir';
        } elseif ($persentaseTotal >= 40) {
            $levelHafalan = 'Tingkat Menengah';
        } elseif ($persentaseTotal >= 10) {
            $levelHafalan = 'Tingkat Dasar';
        }

        $riwayatTerakhir = $userId
            ? ReadingHistory::with('surah')
                ->where('user_id', $userId)
                ->orderByDesc('last_read_at')
                ->first()
            : null;

        return view('progres.index', compact(
            'totalAyat',
            'totalHafal',
            'persentaseTotal',
            'surahsWithStats',
            'totalSelesai',
            'totalSedang',
            'totalBelum',
            'levelHafalan',
            'riwayatTerakhir'
        ));
    }
}
