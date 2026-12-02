<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SurahController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MurojaahController;
use App\Http\Controllers\MurojaahDashboardController;
use App\Models\Surah;
use Illuminate\Http\Request;
use App\Models\ReadingHistory;

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/

Route::get('/home', [
    MurojaahDashboardController::class,
    'home'
])->name('home');

/*
|--------------------------------------------------------------------------
| Surah
|--------------------------------------------------------------------------
*/

Route::get('/surah', [SurahController::class, 'index'])
    ->name('surah.index');

Route::get('/surah/{surah}', [SurahController::class, 'show'])
    ->name('surah.show');


/*
|--------------------------------------------------------------------------
| Surah Last Ayat
|--------------------------------------------------------------------------
*/
Route::post('/surah/{surah}/last-ayat', [SurahController::class, 'saveLastAyat'])
    ->middleware('user.auth')
    ->name('surah.last-ayat');
    
/*
|--------------------------------------------------------------------------
| History
|--------------------------------------------------------------------------
*/


Route::get('/history', function () {
    $history = ReadingHistory::with('surah')
        ->where('user_id', auth()->id())
        ->orderByDesc('last_read_at')
        ->get();

    return view('history', compact('history'));
})->middleware('user.auth')->name('history');


/*
|--------------------------------------------------------------------------
| Guest
|--------------------------------------------------------------------------
*/

Route::get('/guest', function () {
    return redirect()->route('home');
})->name('guest');


/*
|--------------------------------------------------------------------------
| Root
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');

});

/*
|--------------------------------------------------------------------------
| Murojaah
|--------------------------------------------------------------------------
*/

Route::post(
    '/murojaah/ayat/{ayat}/toggle',
    [MurojaahController::class, 'toggle']
)->middleware('user.auth')->name('murojaah.ayat.toggle');

/*
|--------------------------------------------------------------------------
| Dashboard & Sesi Murojaah (Type 2 Al-Qur'an Isyarat)
|--------------------------------------------------------------------------
*/

Route::get('/murojaah', [MurojaahDashboardController::class, 'index'])
    ->name('murojaah.index');

Route::get('/murojaah/surah/{surah}', [MurojaahController::class, 'practice'])
    ->name('murojaah.practice');

/*
|--------------------------------------------------------------------------
| Progres & Statistik Hafalan
|--------------------------------------------------------------------------
*/

Route::get('/progres', [MurojaahDashboardController::class, 'progres'])
    ->name('progres.index');

Route::get('/progress', function () {
    return redirect()->route('progres.index');
});


