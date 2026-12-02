<?php

namespace App\Http\Controllers;

use App\Models\ReadingHistory;
use App\Models\Surah;
use App\Models\UserAyatProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SurahController extends Controller
{
    public function index(Request $request)
    {
        $query = Surah::query();

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_latin', 'like', "%{$search}%")
                  ->orWhere('arti', 'like', "%{$search}%")
                  ->orWhere('nomor', 'like', "%{$search}%");
            });
        }

        $surahs = $query->orderBy('nomor', 'asc')->get();

        return view('surah.index', compact('surahs'));
    }

    public function show(Surah $surah)
    {
        $surah->load([
            'ayats' => function ($query) {
                $query->orderBy('nomor_ayat');
            },
        ]);

        $surahSebelumnya = Surah::where('nomor', '<', $surah->nomor)
            ->orderByDesc('nomor')
            ->first();

        $surahBerikutnya = Surah::where('nomor', '>', $surah->nomor)
            ->orderBy('nomor')
            ->first();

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

            ReadingHistory::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'surah_id' => $surah->id,
                ],
                [
                    'last_read_at' => now(),
                ]
            );
        }

        $totalAyat = $surah->ayats->count();

        $progressPercentage = $totalAyat > 0
            ? (int) round(($memorizedCount / $totalAyat) * 100)
            : 0;

        return view('surah.show', compact(
            'surah',
            'surahSebelumnya',
            'surahBerikutnya',
            'progressAyatIds',
            'memorizedCount',
            'totalAyat',
            'progressPercentage'
        ));
    }

    public function saveLastAyat(Request $request, Surah $surah)
    {
        $validated = $request->validate([
            'nomor_ayat' => ['required', 'integer', 'min:1'],
        ]);

        $nomorAyat = (int) $validated['nomor_ayat'];

        $ayatAda = $surah->ayats()
            ->where('nomor_ayat', $nomorAyat)
            ->exists();

        if (! $ayatAda) {
            return response()->json([
                'message' => 'Nomor ayat tidak ditemukan.',
            ], 422);
        }

        ReadingHistory::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'surah_id' => $surah->id,
            ],
            [
                'last_ayat_number' => $nomorAyat,
                'last_read_at' => now(),
            ]
        );

        return response()->json([
            'message' => 'Posisi bacaan berhasil disimpan.',
        ]);
    }
}
