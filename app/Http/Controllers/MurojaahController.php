<?php

namespace App\Http\Controllers;

use App\Models\Ayat;
use App\Models\ReadingHistory;
use App\Models\Surah;
use App\Models\UserAyatProgress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MurojaahController extends Controller
{
    /**
     * Sesi Muroja'ah Hafalan dengan Bantuan Al-Qur'an Isyarat (Type 2 Al-Qur'an).
     */
    public function practice(Surah $surah)
    {
        $surah->load([
            'ayats' => function ($query) {
                $query->orderBy('nomor_ayat');
            },
        ]);

        $progressAyatIds = [];
        $memorizedCount = 0;

        if (Auth::check()) {
            $progressAyatIds = UserAyatProgress::where('user_id', Auth::id())
                ->where('is_memorized', true)
                ->whereIn('ayat_id', $surah->ayats->pluck('id'))
                ->pluck('ayat_id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $memorizedCount = count($progressAyatIds);

            // Ambil ayat tertinggi yang sudah dihafal di surah ini
            $lastMemorizedNumber = UserAyatProgress::query()
                ->join('ayats', 'user_ayat_progress.ayat_id', '=', 'ayats.id')
                ->where('user_ayat_progress.user_id', Auth::id())
                ->where('user_ayat_progress.is_memorized', true)
                ->where('ayats.surah_id', $surah->id)
                ->orderByDesc('ayats.nomor_ayat')
                ->value('ayats.nomor_ayat');

            $history = ReadingHistory::firstOrNew([
                'user_id' => Auth::id(),
                'surah_id' => $surah->id,
            ]);

            if ($lastMemorizedNumber) {
                $history->last_ayat_number = $lastMemorizedNumber;
            } elseif (!$history->last_ayat_number) {
                $history->last_ayat_number = 1;
            }

            $history->last_read_at = now();
            $history->save();
        }

        $totalAyat = $surah->ayats->count();
        $progressPercentage = $totalAyat > 0
            ? (int) round(($memorizedCount / $totalAyat) * 100)
            : 0;

        $surahSebelumnya = Surah::where('nomor', '<', $surah->nomor)
            ->orderByDesc('nomor')
            ->first();

        $surahBerikutnya = Surah::where('nomor', '>', $surah->nomor)
            ->orderBy('nomor')
            ->first();

        return view('murojaah.practice', compact(
            'surah',
            'surahSebelumnya',
            'surahBerikutnya',
            'progressAyatIds',
            'memorizedCount',
            'totalAyat',
            'progressPercentage'
        ));
    }

    /**
     * Toggle status hafalan ayat (Muroja'ah checklist).
     */
    public function toggle(Request $request, Ayat $ayat): JsonResponse|RedirectResponse
    {
        $userId = Auth::id();

        $progress = UserAyatProgress::firstOrNew([
            'user_id' => $userId,
            'ayat_id' => $ayat->id,
        ]);

        $progress->is_memorized = $progress->exists
            ? ! $progress->is_memorized
            : true;

        $progress->save();

        // Perbarui riwayat titik hafalan terakhir
        if ($progress->is_memorized) {
            ReadingHistory::updateOrCreate(
                [
                    'user_id' => $userId,
                    'surah_id' => $ayat->surah_id,
                ],
                [
                    'last_ayat_number' => $ayat->nomor_ayat,
                    'last_read_at' => now(),
                ]
            );
        } else {
            // Jika dibatalkan, cari ayat tertinggi lain yang masih dihafal di surah ini
            $highestMemorized = UserAyatProgress::query()
                ->join('ayats', 'user_ayat_progress.ayat_id', '=', 'ayats.id')
                ->where('user_ayat_progress.user_id', $userId)
                ->where('user_ayat_progress.is_memorized', true)
                ->where('ayats.surah_id', $ayat->surah_id)
                ->orderByDesc('ayats.nomor_ayat')
                ->value('ayats.nomor_ayat');

            ReadingHistory::updateOrCreate(
                [
                    'user_id' => $userId,
                    'surah_id' => $ayat->surah_id,
                ],
                [
                    'last_ayat_number' => $highestMemorized ?: 1,
                    'last_read_at' => now(),
                ]
            );
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'is_memorized' => $progress->is_memorized,
                'nomor_ayat' => $ayat->nomor_ayat,
                'message' => $progress->is_memorized
                    ? 'Ayat ' . $ayat->nomor_ayat . ' berhasil ditandai sudah hafal.'
                    : 'Tanda hafalan ayat ' . $ayat->nomor_ayat . ' berhasil dibatalkan.',
            ]);
        }

        $previousUrl = strtok(url()->previous(), '#');
        $anchor = '#ayat-' . $ayat->nomor_ayat;

        return redirect()->to($previousUrl . $anchor)->with(
            'success',
            $progress->is_memorized
                ? 'Ayat berhasil ditandai sudah hafal.'
                : 'Tanda hafalan berhasil dihapus.'
        );
    }
}
