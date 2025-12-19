    <?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\WelcomeController;
    use App\Http\Controllers\DashboardController;
    use App\Http\Controllers\DaftarUlangController;
    use App\Http\Controllers\FormController;
    use App\Http\Controllers\CekStatusController;

    Route::get('/welcome', [WelcomeController::class, 'index'])->name('welcome');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/admin/dataMaster', [DashboardController::class, 'edit'])->name('admin.dataMaster');
    Route::post('/admin/dataMaster', [DashboardController::class, 'update'])->name('admin.dataMaster.update');

    Route::get('/daftarUlang', [DaftarUlangController::class, 'index'])->name('daftarUlang');
    Route::get('/admin/daftarUlang', [DaftarUlangController::class, 'daftarUlang'])->name('admin.daftarUlang');

    Route::get('/form1/{id?}', [FormController::class, 'form1'])->name('form1');
    Route::post('/form1', [FormController::class, 'storeForm1'])->name('form1.store');

    Route::get('/form2/{id}', [FormController::class, 'form2'])->name('form2');
    Route::post('/form2/{id}', [FormController::class, 'storeForm2'])->name('form2.store');

    Route::get('/form3/{id}', [FormController::class, 'form3'])->name('form3');
    Route::post('/form3/{id}', [FormController::class, 'storeForm3'])->name('form3.store');

    Route::get('/form4/{id}', [FormController::class, 'form4'])->name('form4');
    Route::post('/form4/{id}', [FormController::class, 'storeForm4'])->name('form4.store');

    Route::get('/form6/{id}', [FormController::class, 'form6'])->name('form6');


    // READ ALL
    Route::get('/admin/dataPendaftar/{status?}', [FormController::class, 'dataPendaftar'])
        ->where('status', '^(semua|diproses|diterima|ditolak)?$')
        ->name('admin.dataPendaftar');
        
    // READ detail
    Route::get('/pendaftaran/{id}', [FormController::class, 'lihatDetail'])
        ->name('admin.lihatDetail');

    // EDIT
    Route::get('/admin/pendaftaran/{id}/edit', [FormController::class, 'edit'])
        ->name('admin.editPendaftar');

    // UPDATE
    Route::put('/admin/pendaftar/{id}', [FormController::class, 'update'])->name('admin.updatePendaftar');

    // DELETE
    Route::delete('/admin/pendaftaran/{id}', [FormController::class, 'destroy'])
        ->name('admin.destroyPendaftar');


    Route::get('/form5', [DaftarUlangController::class, 'form5'])->name('form5');

    Route::get('/admin/dashboard', [FormController::class, 'total'])->name('admin.dashboard');

    

    Route::get('/cekStatus', [CekStatusController::class, 'index'])->name('cekStatus');
    Route::post('/hasil', [CekStatusController::class, 'hasil'])->name('hasil');

    Route::get('/bukti/{id}', [CekStatusController::class, 'bukti'])->name('bukti');

    // ===== LAPORAN =====
    Route::get('/admin/laporan', [FormController::class, 'laporan'])
        ->name('admin.laporan');

    Route::get('/admin/laporan/export', [FormController::class, 'exportLaporanBayarForm'])
        ->name('admin.laporan.export');

    

