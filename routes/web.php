<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DaftarUlangController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\CekStatusController;
use App\Http\Controllers\Admin\AuthController;

/*
|--------------------------------------------------------------------------
| PUBLIC / LANDING
|--------------------------------------------------------------------------
*/

// Landing page → /
Route::get('/', [WelcomeController::class, 'index'])->name('landing');

// Redirect lama
Route::redirect('/welcome', '/');
Route::redirect('/dashboard', '/');

Route::get('/daftarUlang', [DaftarUlangController::class, 'index'])->name('daftarUlang');

Route::get('/cekStatus', [CekStatusController::class, 'index'])->name('cekStatus');
Route::post('/hasil', [CekStatusController::class, 'hasil'])->name('hasil');
Route::get('/bukti/{id}', [CekStatusController::class, 'bukti'])->name('bukti');

/*
|--------------------------------------------------------------------------
| FORM PENDAFTARAN
|--------------------------------------------------------------------------
*/

Route::get('/form1/{id?}', [FormController::class, 'form1'])->name('form1');
Route::post('/form1', [FormController::class, 'storeForm1'])->name('form1.store');

Route::get('/form2/{id}', [FormController::class, 'form2'])->name('form2');
Route::post('/form2/{id}', [FormController::class, 'storeForm2'])->name('form2.store');

Route::get('/form3/{id}', [FormController::class, 'form3'])->name('form3');
Route::post('/form3/{id}', [FormController::class, 'storeForm3'])->name('form3.store');

Route::get('/form4/{id}', [FormController::class, 'form4'])->name('form4');
Route::post('/form4/{id}', [FormController::class, 'storeForm4'])->name('form4.store');

Route::get('/form5', [DaftarUlangController::class, 'form5'])->name('form5');
Route::get('/form6/{id}', [FormController::class, 'form6'])->name('form6');


/*
|--------------------------------------------------------------------------
| ADMIN AUTH (TANPA LOGIN)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login']);
});


/*
|--------------------------------------------------------------------------
| ADMIN PANEL (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware('auth')->group(function () {

    // Dashboard admin → /admin
    Route::get('/', [FormController::class, 'total'])->name('admin.dashboard');

    // LOGOUT (INI YANG KURANG)
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('admin.logout');

    // Data master
    Route::get('/dataMaster', [DashboardController::class, 'edit'])->name('admin.dataMaster');
    Route::post('/dataMaster', [DashboardController::class, 'update'])->name('admin.dataMaster.update');

    // Daftar ulang admin
    Route::get('/daftarUlang', [DaftarUlangController::class, 'daftarUlang'])->name('admin.daftarUlang');

    // READ ALL
    Route::get('/dataPendaftar/{status?}', [FormController::class, 'dataPendaftar'])
        ->where('status', '^(semua|diproses|diterima|ditolak)?$')
        ->name('admin.dataPendaftar');

    // DETAIL
    Route::get('/pendaftaran/{id}', [FormController::class, 'lihatDetail'])
        ->name('admin.lihatDetail');

    // EDIT
    Route::get('/pendaftaran/{id}/edit', [FormController::class, 'edit'])
        ->name('admin.editPendaftar');

    // UPDATE
    Route::put('/pendaftar/{id}', [FormController::class, 'update'])
        ->name('admin.updatePendaftar');

    // DELETE
    Route::delete('/pendaftaran/{id}', [FormController::class, 'destroy'])
        ->name('admin.destroyPendaftar');

    // LAPORAN
    Route::get('/laporan', [FormController::class, 'laporan'])
        ->name('admin.laporan');

    Route::get('/laporan/export', [FormController::class, 'exportLaporanBayarForm'])
        ->name('admin.laporan.export');

    // LAPORAN PENDAFTARAN (dengan filter)
    Route::get('/laporan/pendaftaran', [FormController::class, 'laporanPendaftaran'])
        ->name('admin.laporan.pendaftaran');

    // EXPORT LAPORAN PENDAFTARAN (berdasarkan filter)
    Route::get('/laporan/pendaftaran/export', [FormController::class, 'exportLaporanPendaftaran'])
        ->name('admin.laporan.pendaftaran.export');
    
});
