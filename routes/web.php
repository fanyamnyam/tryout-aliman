<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Guru\TryoutController;
use App\Http\Controllers\Siswa\SiswaController;
use App\Http\Controllers\Orangtua\OrangTuaController; // 🔥 Memanggil Controller Orang Tua
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| PUBLIC & AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::get('/loadtest/exam/{id}', [SiswaController::class, 'loadTestExam'])
    ->name('loadtest.exam');

Route::get('/', fn() => view('pilih-role'))->name('landing');
Route::get('/pilih-role', fn() => view('pilih-role'))->name('pilih-role');

Route::get('/login/{role}', function ($role) {
    if (!in_array($role, ['admin', 'guru', 'siswa', 'orang_tua'])) abort(404);
    if (Auth::check()) {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
    }
    return view('auth.login', ['role' => $role]);
})->name('login.role');

/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECTOR (Universal)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    $user = Auth::user();
    if (!$user) return redirect()->route('login.role', ['role' => 'siswa']);

    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'guru'  => redirect()->route('guru.dashboard'),
        'siswa' => redirect()->route('siswa.dashboard'),
        'orang_tua'  => redirect()->route('orang_tua.dashboard'),
        default => abort(403),
    };
})->middleware('auth');

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (Middleware Auth)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Global Profile
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    /* ================= ADMIN ================= */
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard', [
            'siswaCount' => \App\Models\User::where('role', 'siswa')->count(),
            'guruCount'  => \App\Models\User::where('role', 'guru')->count(),
            'adminCount' => \App\Models\User::where('role', 'admin')->count(),
            'orang_tuaCount'  => \App\Models\User::whereIn('role', ['orang_tua', 'orang_tua'])->count(),
        ]);
    })->name('dashboard');

    Route::resource('users', UserController::class);
});

    /* ================= GURU ================= */
    Route::middleware(['role:guru'])->prefix('guru')->name('guru.')->group(function () {
        Route::get('/dashboard', [TryoutController::class, 'dashboard'])->name('dashboard');
        Route::get('/monitoring/siswa/{id}', [TryoutController::class, 'studentDetail'])->name('monitoring.student-detail');
        Route::get('/monitoring/result/{id}', [TryoutController::class, 'studentResult'])->name('monitoring.result');
        Route::get('/monitoring/result/{id}/download', [TryoutController::class, 'downloadStudentResult'])->name('monitoring.download-result');
        Route::post('/monitoring/siswa/{id}/overall-comment', [TryoutController::class, 'saveOverallComment'])->name('monitoring.overall-comment');
        Route::post('/monitoring/result/{id}/comment', [TryoutController::class, 'saveResultComment'])->name('monitoring.result-comment');
        
        Route::controller(TryoutController::class)->group(function () {
            Route::get('/tryout', 'index')->name('tryout.index');
            Route::get('/tryout/create', 'create')->name('tryout.create');
            Route::post('/tryout', 'store')->name('tryout.store');
            Route::get('/tryout/{id}/edit', 'edit')->name('tryout.edit');
            Route::put('/tryout/{id}', 'update')->name('tryout.update');
            Route::delete('/tryout/{id}', 'destroy')->name('tryout.destroy');

            Route::get('/tryout/{id}/questions', 'questions')->name('tryout.questions');
            Route::post('/tryout/{id}/questions', 'storeQuestion')->name('tryout.questions.store');
            Route::post('/tryout/{id}/questions/reorder', 'reorderQuestions')->name('tryout.questions.reorder');
            Route::delete('/tryout/{id}/questions/{questionId}', 'destroyQuestion')->name('tryout.questions.destroy');

            Route::get('/tryout/{id}/preview', 'preview')->name('tryout.preview');
            Route::post('/tryout/{id}/publish', 'publish')->name('tryout.publish');
            Route::get('/tryout/{id}/download', 'download')->name('tryout.download');
            
            // Route untuk menghentikan tryout yang sedang berjalan
            Route::post('/tryout/{id}/stop', 'stopExam')->name('tryout.stop');
            
            // Route untuk menduplikasi tryout
            Route::post('/tryout/{id}/duplicate', 'duplicate')->name('tryout.duplicate');
        });

        Route::get('/monitoring', [TryoutController::class, 'monitoring'])->name('monitoring.index');
    });


    /* ================= SISWA ================= */
    Route::middleware(['role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
        Route::get('/dashboard', [SiswaController::class, 'index'])->name('dashboard');
        Route::get('/tryout', [SiswaController::class, 'tryoutIndex'])->name('tryout.index');
        Route::get('/laporan', [SiswaController::class, 'laporanIndex'])->name('laporan.index');

        // Tambahan Rute untuk Pengerjaan Soal
        Route::get('/tryout/{id}/start', [SiswaController::class, 'start'])->name('tryout.start');
        Route::post('/tryout/{id}/validate', [SiswaController::class, 'validateToken'])->name('tryout.validate');
        Route::get('/tryout/{id}/exam', [SiswaController::class, 'exam'])->name('tryout.exam');
        
        // Buang "siswa." di depannya karena sudah ada dari name('siswa.') di grup atas
        Route::post('/tryout/{id}/submit', [SiswaController::class, 'submitExam'])->name('tryout.submit');
        
        // Rute untuk halaman hasil/pembahasan
        Route::get('/tryout/{id}/result', [SiswaController::class, 'result'])->name('tryout.result');
        
        // Rute untuk mengunduh laporan PDF hasil belajar siswa
        Route::get('/tryout/{id}/download-result', [SiswaController::class, 'downloadResult'])->name('tryout.download-result');
    });

    /* ================= orang_tua ================= */
    Route::middleware(['role:orang_tua'])->prefix('orang_tua')->name('orang_tua.')->group(function () {
        Route::get('/dashboard', [OrangTuaController::class, 'index'])->name('dashboard');

        Route::get('/laporan', [OrangTuaController::class, 'laporanIndex'])->name('laporan.index');
        Route::get('/tryout/{id}/result', [OrangTuaController::class, 'result'])->name('tryout.result');
        Route::get('/tryout/{id}/download-result', [OrangTuaController::class, 'downloadResult'])->name('tryout.download-result');
    });

});

require __DIR__.'/auth.php';