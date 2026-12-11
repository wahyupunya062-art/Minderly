<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KuesionerController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TeamChatController;
use App\Http\Controllers\ProyekController;
use App\Http\Controllers\AutoTeamController;
use App\Http\Controllers\KalenderController;
use App\Http\Controllers\RiwayatTugasController;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});


/*
|--------------------------------------------------------------------------
| Login dan Register
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');
});


/*
|--------------------------------------------------------------------------
| Halaman yang Memerlukan Login
|--------------------------------------------------------------------------
*/

    Route::middleware([
        'auth',
        'kuesioner.complete',
    ])->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // Kuesioner Profil
    Route::get('/kuesioner', [KuesionerController::class, 'create'])
        ->name('kuesioner.create');

    Route::post('/kuesioner', [KuesionerController::class, 'store'])
        ->name('kuesioner.store');


    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // Pengaturan Akun
    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile/update', [ProfileController::class, 'update'])
        ->name('profile.update');


    // Notifikasi
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])
        ->name('notifikasi.index');


   
    // ==========================================
    // KOLABORASI TIM
    // ==========================================

    Route::get('/teams', [TeamController::class, 'index'])
        ->name('teams.index');

    Route::get('/teams/create', [TeamController::class, 'create'])
        ->name('teams.create');

    Route::post('/teams', [TeamController::class, 'store'])
        ->name('teams.store');

    // Bergabung melalui undangan
    Route::get('/teams/invite/{token}', [TeamController::class, 'joinByInvite'])
        ->name('teams.invite.join');

    // Chat Tim
    Route::get('/teams/{team}/chat', [TeamChatController::class, 'index'])
        ->name('teams.chat.index');
    // Halaman Manajemen Proyek berdasarkan Tim
    Route::get('/teams/{team}/projects', [TeamController::class, 'projects'])
    ->name('teams.projects.index');

    Route::post('/teams/{team}/chat', [TeamChatController::class, 'store'])
        ->name('teams.chat.store');

    // Tambah Anggota
    Route::post('/teams/{team}/members', [TeamController::class, 'addMember'])
        ->name('teams.members.store');

    // Hapus Anggota
    Route::delete('/teams/{team}/members/{member}', [TeamController::class, 'removeMember'])
        ->name('teams.members.destroy');

    // Buat Undangan
    Route::post('/teams/{team}/invite', [TeamController::class, 'generateInvite'])
        ->name('teams.invite.generate');

    // Buat Proyek dalam Tim
    Route::post('/teams/{team}/projects', [TeamController::class, 'storeProject'])
        ->name('teams.projects.store');
    
    // ==========================================
    // REKOMENDASI PEMBAGIAN TUGAS OTOMATIS
    // ==========================================

    // Membuat rekomendasi pembagian tugas
    Route::post(
        '/teams/{team}/projects/{idProyek}/recommendations',
        [AutoTeamController::class, 'recommend']
    )->name('teams.rekomendasi.generate');

    // Melihat hasil rekomendasi pembagian tugas
    Route::get(
        '/teams/{team}/projects/{idProyek}/recommendations',
        [AutoTeamController::class, 'index']
    )->name('teams.rekomendasi.index');

    // Menyetujui dan membagikan tugas kepada anggota
    Route::post(
        '/teams/{team}/projects/{idProyek}/recommendations/approve',
        [AutoTeamController::class, 'approve']
    )->name('teams.rekomendasi.approve');

    // Edit Nama Tim
    Route::put('/teams/{team}', [TeamController::class, 'update'])
        ->name('teams.update');

    // Hapus Tim
    Route::delete('/teams/{team}', [TeamController::class, 'destroy'])
        ->name('teams.destroy');

    // Detail Tim (letakkan paling bawah)
    Route::get('/teams/{team}', [TeamController::class, 'show'])
        ->name('teams.show');


    /*
    |--------------------------------------------------------------------------
    | Manajemen Proyek Lama
    |--------------------------------------------------------------------------
    */

    Route::prefix('proyek')->name('proyek.')->group(function () {

        Route::get('/', [ProyekController::class, 'index'])
            ->name('index');

        Route::get('/buat', [ProyekController::class, 'create'])
            ->name('create');

        Route::post('/simpan', [ProyekController::class, 'store'])
            ->name('store');

        Route::get('/{id}', [ProyekController::class, 'show'])
            ->whereNumber('id')
            ->name('show');
    });


    /*
    |--------------------------------------------------------------------------
    | Kalender dan Jadwal
    |--------------------------------------------------------------------------
    */

    Route::get('/kalender', [KalenderController::class, 'index'])
        ->name('kalender.index');

    Route::post('/kalender/agenda', [KalenderController::class, 'store'])
        ->name('kalender.store');

    Route::delete('/kalender/agenda/{agenda}', [KalenderController::class, 'destroy'])
        ->name('kalender.destroy');


    /*
    |--------------------------------------------------------------------------
    | Riwayat Tugas
    |--------------------------------------------------------------------------
    */

    Route::get('/riwayat-tugas', [RiwayatTugasController::class, 'index'])
        ->name('riwayat.index');


    /*
    |--------------------------------------------------------------------------
    | Manajemen Tugas
    |--------------------------------------------------------------------------
    */

    Route::prefix('tugas')->name('tugas.')->group(function () {

        Route::get('/', [TugasController::class, 'index'])
            ->name('index');

        Route::get('/tambah', [TugasController::class, 'create'])
            ->name('create');

        Route::post('/simpan', [TugasController::class, 'store'])
            ->name('store');

        Route::get('/edit/{id}', [TugasController::class, 'edit'])
            ->name('edit');

        Route::put('/update/{id}', [TugasController::class, 'update'])
            ->name('update');

        Route::delete('/hapus/{id}', [TugasController::class, 'destroy'])
            ->name('destroy');
    });

});
