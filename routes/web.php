<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\IndoRegionController;
use App\Http\Controllers\PerangkatPembelajaranController;
use App\Http\Controllers\GuruMapelController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\JenisPerangkatController;

Route::get('/', function () {
    return view('splash');
});

Route::middleware('auth')->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard')
        ->middleware('role:super_admin,admin,karyawan');

    Route::prefix('profile')->name('profile.')->middleware('role:super_admin,admin,karyawan')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::get('/password', [ProfileController::class, 'password'])->name('password');
        Route::patch('/password', [ProfileController::class, 'updatePassword'])->name('update.password');
    });

    // JABATAN
    Route::prefix('jabatan')->name('jabatan.')->middleware('akses:jabatan,C,R,U,D')->group(function () {
        Route::get('/', [JabatanController::class, 'index'])->name('index');
        Route::get('/create', [JabatanController::class, 'create'])->name('create');
        Route::post('/', [JabatanController::class, 'store'])->name('store');
        Route::get('/{jabatan}/edit', [JabatanController::class, 'edit'])->name('edit');
        Route::put('/{jabatan}', [JabatanController::class, 'update'])->name('update');
        Route::delete('/{jabatan}', [JabatanController::class, 'destroy'])->name('destroy');
    });

    // MATA PELAJARAN
    Route::prefix('mapel')->name('mapel.')->middleware('akses:mapel,C,R,U,D')->group(function () {
        Route::get('/', [MapelController::class, 'index'])->name('index');
        Route::get('/create', [MapelController::class, 'create'])->name('create');
        Route::post('/', [MapelController::class, 'store'])->name('store');
        Route::get('/{mapel}/edit', [MapelController::class, 'edit'])->name('edit');
        Route::put('/{mapel}', [MapelController::class, 'update'])->name('update');
        Route::delete('/{mapel}', [MapelController::class, 'destroy'])->name('destroy');
    });

    // JENIS PERANGKAT
    Route::prefix('jenisperangkat')->name('jenisperangkat.')->middleware('akses:jenisperangkat,C,R,U,D')->group(function () {
        Route::get('/', [JenisPerangkatController::class, 'index'])->name('index');
        Route::get('/create', [JenisPerangkatController::class, 'create'])->name('create');
        Route::post('/', [JenisPerangkatController::class, 'store'])->name('store');
        Route::get('/{jenisperangkat}/edit', [JenisPerangkatController::class, 'edit'])->name('edit');
        Route::put('/{jenisperangkat}', [JenisPerangkatController::class, 'update'])->name('update');
        Route::delete('/{jenisperangkat}', [JenisPerangkatController::class, 'destroy'])->name('destroy');
    });

    // KARYAWAN (CRUD)
    Route::prefix('karyawan')->name('karyawan.')->middleware('akses:data_karyawan,C,R,U,D')->group(function () {
        Route::get('/', [KaryawanController::class, 'index'])->name('index');
        Route::get('/create', [KaryawanController::class, 'create'])->name('create');
        Route::post('/', [KaryawanController::class, 'store'])->name('store');
        Route::get('/{karyawan}', [KaryawanController::class, 'show'])->name('show');
        Route::get('/{karyawan}/edit', [KaryawanController::class, 'edit'])->name('edit');
        Route::put('/{karyawan}', [KaryawanController::class, 'update'])->name('update');
        Route::delete('/{karyawan}', [KaryawanController::class, 'destroy'])->name('destroy');
    });

    // KARYAWAN (RESET PASSWORD & KIRIM ULANG)
    Route::prefix('karyawan')->name('karyawan.')->group(function () {
        Route::post('{karyawan}/reset-password', [KaryawanController::class, 'resetPassword'])
            ->name('reset-password')
            ->middleware(['role:super_admin,admin', 'akses:data_karyawan,U']);
        
        Route::post('{karyawan}/kirim-ulang-kredensial', [KaryawanController::class, 'kirimUlangKredensial'])
            ->name('kirim-ulang-kredensial')
            ->middleware(['role:super_admin,admin', 'akses:data_karyawan,U']);
    });

    // PERANGKAT PEMBELAJARAN
    Route::prefix('perangkat')->name('perangkat.')->middleware('akses:perangkat_pembelajaran,R')->group(function () {
        Route::get('/', [PerangkatPembelajaranController::class, 'index'])->name('index');
        Route::get('/jenis/{jenisID}', [PerangkatPembelajaranController::class, 'byJenis'])->name('by.jenis');
        Route::get('/jenis/{jenisID}/mapel/{guruMapelID}', [PerangkatPembelajaranController::class, 'byMapel'])->name('by.mapel');
        Route::get('/create', [PerangkatPembelajaranController::class, 'create'])->name('create');
        Route::post('/', [PerangkatPembelajaranController::class, 'store'])->name('store');
        
        Route::get('/download/{id}', [PerangkatPembelajaranController::class, 'download'])->name('download');
        Route::get('/preview/{id}', [PerangkatPembelajaranController::class, 'preview'])->name('preview');
        
        Route::get('/log-aktivitas', [PerangkatPembelajaranController::class, 'logAktivitas'])
            ->name('log.aktivitas')
            ->middleware('role:super_admin,admin');

        Route::post('/{perangkat}/update-status', [PerangkatPembelajaranController::class, 'updateStatus'])
            ->name('update.status')
            ->middleware('role:super_admin,admin');
        
        Route::get('/export-excel/{jenisID}/{guruMapelID}', [PerangkatPembelajaranController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export-pdf/{jenisID}/{guruMapelID}', [PerangkatPembelajaranController::class, 'exportPDF'])->name('export.pdf');
        Route::get('/export-all-excel', [PerangkatPembelajaranController::class, 'exportAllExcel'])->name('export.all.excel');
        Route::get('/export-all-pdf', [PerangkatPembelajaranController::class, 'exportAllPDF'])->name('export.all.pdf');
        Route::get('/export-by-jenis-excel/{jenisID}', [PerangkatPembelajaranController::class, 'exportByJenisExcel'])->name('export.by.jenis.excel');
        Route::get('/export-by-jenis-pdf/{jenisID}', [PerangkatPembelajaranController::class, 'exportByJenisPDF'])->name('export.by.jenis.pdf');
        
        Route::get('/{perangkat}/edit', [PerangkatPembelajaranController::class, 'edit'])->name('edit');
        Route::put('/{perangkat}', [PerangkatPembelajaranController::class, 'update'])->name('update');
        Route::delete('/{perangkat}', [PerangkatPembelajaranController::class, 'destroy'])->name('destroy');
        Route::get('/{perangkat}', [PerangkatPembelajaranController::class, 'show'])->name('show');
    });

    // FAVORIT
    Route::get('/favorit-saya', [PerangkatPembelajaranController::class, 'daftarFavorit'])->name('favorit.saya');
    Route::post('/favorit-saya/{id}', [PerangkatPembelajaranController::class, 'toggleFavorit'])->name('favorit.toggle');

    // GURU MAPEL (KARYAWAN)
    Route::get('/gurumapel/mapel-saya', [GuruMapelController::class, 'mapelKaryawan'])
        ->name('gurumapel.mapel-saya')
        ->middleware('role:karyawan');

    // GURU MAPEL (CRUD)
    Route::prefix('gurumapel')->name('gurumapel.')->group(function () {
        Route::get('/', [GuruMapelController::class, 'index'])->name('index');
        Route::get('/create', [GuruMapelController::class, 'create'])->name('create');
        Route::post('/', [GuruMapelController::class, 'store'])->name('store');
        Route::get('/{guruMapelID}/edit', [GuruMapelController::class, 'edit'])->name('edit');
        Route::put('/{guruMapelID}', [GuruMapelController::class, 'update'])->name('update');
        Route::delete('/{guruMapelID}', [GuruMapelController::class, 'destroy'])->name('destroy');
        Route::get('/{guruMapelID}', [GuruMapelController::class, 'show'])->name('show');
        
        Route::get('/guru/{karyawanID}/mapel', [GuruMapelController::class, 'getMapelByGuru'])->name('mapel.by.guru');
        Route::get('/mapel/{guruMapelID}/jenis', [GuruMapelController::class, 'getJenisByMapel'])->name('jenis.by.mapel');
        Route::get('/mapel/{guruMapelID}/jenis/{jenisID}/files', [GuruMapelController::class, 'getFilesByJenis'])->name('files.by.jenis');
    });

    // INDONESIA REGION
    Route::prefix('indoregion')->name('indoregion.')->middleware('role:super_admin,admin,karyawan')->group(function () {
        Route::get('/kabupaten/{provinsiID}', [IndoRegionController::class, 'getKabupaten'])->name('kabupaten');
        Route::get('/kecamatan/{kabupatenID}', [IndoRegionController::class, 'getKecamatan'])->name('kecamatan');
        Route::get('/desa/{kecamatanID}', [IndoRegionController::class, 'getDesa'])->name('desa');
    });

});

require __DIR__.'/auth.php';