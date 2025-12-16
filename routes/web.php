<?php

use App\Models\DokRek;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PlFtiController;
use Illuminate\Container\Attributes\Auth;
use App\Http\Controllers\CplBpmController;
use App\Http\Controllers\CplFebController;
use App\Http\Controllers\CplFtiController;
use App\Http\Controllers\DokRekController;
use App\Http\Controllers\RataMTController;
use App\Http\Controllers\CpProdiController;
use App\Http\Controllers\RataIpkController;
use App\Http\Controllers\CplDosenController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterDokController;
use App\Http\Controllers\TargetRekController;
use App\Http\Controllers\KaryaDosenController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\KaryaMhsFtiController;
use App\Http\Controllers\TargetDosenController;
use App\Http\Controllers\TargetFakulController;
use App\Http\Controllers\DokKebijakanController;
use App\Http\Controllers\BukuKurikulumController;
use App\Http\Controllers\MasterCPLadminController;
use App\Http\Controllers\PrestasiMhsFtiController;
use App\Http\Controllers\RekognisiDosenController;
use App\Http\Controllers\ValidasiMhsHkiController;
use App\Http\Controllers\ValidasiSerkomController;
use App\Http\Controllers\AdminSubmissionController;
use App\Http\Controllers\MahasiswaHkiFtiController;
use App\Http\Controllers\MasterDokumentsController;
use App\Http\Controllers\PublikasiMhsFtiController;
use App\Http\Controllers\KaryaMhsValidateController;
use App\Http\Controllers\KesesuaianBidangController;
use App\Http\Controllers\ValidasiPrestasiController;
use App\Http\Controllers\MasterDokumentRekController;
use App\Http\Controllers\ValidasiPublikasiController;
use App\Http\Controllers\MahasiswadiadopFtiController;
use App\Http\Controllers\MasterDokumentBukuController;
use App\Http\Controllers\RektoratSubmissionController;
use App\Http\Controllers\SertifikasiKompFtiController;
use App\Http\Controllers\MahasiswaLainnyaFtiController;
use App\Http\Controllers\MasterDokumentProdiController;
use App\Http\Controllers\PeninjauanKurikulumController;
use App\Http\Controllers\SertifKompetensiFtiController;
use App\Http\Controllers\ValidasiKaryaAdopsiController;
use App\Http\Controllers\Admin\MasterDocumentController;
use App\Http\Controllers\PrestasiMahasiswaFtiController;
use App\Http\Controllers\ValidateDokKebijakanController;
use App\Http\Controllers\ValidateBukuKurikulumController;
use App\Http\Controllers\MasterDokumenPeninjauanController;
use App\Http\Controllers\MasterDokumentPeninjauanController;
use App\Http\Controllers\MasterDokumentBukuKurikulumController;
use App\Http\Controllers\ValidatePeninjauanKurikulumController;
use App\Http\Controllers\MasterDokumentPeninjaunProdiController;
use App\Http\Controllers\Rektorat\MasterDokumenRektoratController;
use App\Http\Controllers\Admin\SubmissionController as ControllersAdminSubmissionController;
use App\Http\Controllers\MasterDokumenRektoratController as ControllersMasterDokumenRektoratController;
use App\Http\Controllers\MasterDokumentBukuRektoratController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');


//login
Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('login', [AuthController::class, 'loginProses'])->name('loginProses');

//Logout
Route::get('logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('master-documents', MasterDocumentController::class)
            ->except(['show']);
    });

// // Rektorat
// Route::middleware(['auth', 'role:rektorat'])->group(function () {
//     Route::get('submissions',       [SubmissionController::class, 'index'])
//         ->name('submissions.index');
//     Route::get('submissions/create', [SubmissionController::class, 'create'])
//         ->name('submissions.create');
//     Route::post('submissions',      [SubmissionController::class, 'store'])
//         ->name('submissions.store');
// });

// Route::middleware(['auth', 'role:admin'])
//     ->prefix('admin')
//     ->name('admin.')
//     ->group(function () {
//         Route::get('submissions/pending',        [ControllersAdminSubmissionController::class, 'pending'])
//             ->name('submissions.pending');
//         Route::get('submissions/{submission}/edit', [ControllersAdminSubmissionController::class, 'edit'])
//             ->name('submissions.edit');
//         Route::patch('submissions/{submission}',  [ControllersAdminSubmissionController::class, 'update'])
//             ->name('submissions.update');
//     });






//MENU ADMIN-BPM
Route::middleware('checkLogin')->group(
    function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // MASTER DOKUMEN ADMIN-BPM
        Route::prefix('master-dokumen')->group(function () {
            Route::get('/', [MasterDokumentsController::class, 'index'])->name('master-dokumen');
            Route::get('/create', [MasterDokumentsController::class, 'create'])->name('master-dokumenCreate');
            Route::post('/', [MasterDokumentsController::class, 'store'])->name('master-dokumen.store');
            Route::get('/{id}/edit', [MasterDokumentsController::class, 'edit'])->name('master-dokumen.edit');
            Route::put('/{id}', [MasterDokumentsController::class, 'update'])->name('master-dokumen.update');
            Route::delete('/{id}', [MasterDokumentsController::class, 'destroy'])->name('master-dokumen.destroy');
            Route::get('/{id}', [MasterDokumentsController::class, 'show'])->name('master-dokumen.show');

            // Route untuk AJAX dan file operations
            Route::get('/{id}/detail', [MasterDokumentsController::class, 'getDetail'])->name('master-dokumen.detail');
            Route::get('/{id}/view', [MasterDokumentsController::class, 'viewFile'])->name('master-dokumen.view');
            Route::get('/{id}/download', [MasterDokumentsController::class, 'downloadFile'])->name('master-dokumen.download');
        });




        // MASTER DOKUMEN ADMIN-BPM
        Route::get('master-dokumen-buku', [MasterDokumentBukuKurikulumController::class, 'index'])->name('master-dokumen-buku');
        Route::get('master-dokumen-buku/create', [MasterDokumentBukuKurikulumController::class, 'create'])->name('master-dokumen-bukuCreate');
        Route::post('master-dokumen-buku', [MasterDokumentBukuKurikulumController::class, 'store'])->name('master-dokumen-buku.store');

        // ROUTES DENGAN PARAMETER SPESIFIK HARUS DIDAHULUKAN
        Route::get('master-dokumen-buku/{id}/edit', [MasterDokumentBukuKurikulumController::class, 'edit'])->name('master-dokumen-buku.edit');
        Route::get('master-dokumen-buku/{id}/view', [MasterDokumentBukuKurikulumController::class, 'viewFile'])->name('master-dokumen-buku.view');
        Route::get('master-dokumen-buku/{id}/download', [MasterDokumentBukuKurikulumController::class, 'downloadFile'])->name('master-dokumen-buku.download');
        Route::get('master-dokumen-buku/{id}/detail', [MasterDokumentBukuKurikulumController::class, 'getDetail'])->name('master-dokumen-buku.detail');

        // ROUTES GENERIC HARUS DI AKHIR
        Route::put('master-dokumen-buku/{id}', [MasterDokumentBukuKurikulumController::class, 'update'])->name('master-dokumen-buku.update');
        Route::delete('master-dokumen-buku/{id}', [MasterDokumentBukuKurikulumController::class, 'destroy'])->name('master-dokumen-buku.destroy');
        Route::get('master-dokumen-buku/{id}', [MasterDokumentBukuKurikulumController::class, 'show'])->name('master-dokumen-buku.show');



        Route::get('master-dokumen-peninjauan', [MasterDokumentPeninjauanController::class, 'index'])->name('master-dokumen-peninjauan');
        // Route create - form tambah dokumen baru
        Route::get('master-dokumen-peninjauan/create', [MasterDokumentPeninjauanController::class, 'create'])->name('master-dokumen-peninjauan.create');

        // Route store - simpan dokumen baru
        Route::post('master-dokumen-peninjauan', [MasterDokumentPeninjauanController::class, 'store'])->name('master-dokumen-peninjauan.store');

        // ROUTES DENGAN PARAMETER SPESIFIK - HARUS DIDAHULUKAN SEBELUM ROUTE GENERIC

        // Route edit - form edit dokumen
        Route::get('master-dokumen-peninjauan/{id}/edit', [MasterDokumentPeninjauanController::class, 'edit'])->name('master-dokumen-peninjauan.edit');

        // Route view - melihat file dokumen
        Route::get('master-dokumen-peninjauan/{id}/view', [MasterDokumentPeninjauanController::class, 'viewFile'])->name('master-dokumen-peninjauan.view');

        // Route download - unduh file dokumen
        Route::get('master-dokumen-peninjauan/{id}/download', [MasterDokumentPeninjauanController::class, 'downloadFile'])->name('master-dokumen-peninjauan.download');

        // Route detail - mendapatkan detail dokumen (API)
        Route::get('master-dokumen-peninjauan/{id}/detail', [MasterDokumentPeninjauanController::class, 'getDetail'])->name('master-dokumen-peninjauan.detail');

        // ROUTES GENERIC - HARUS DI AKHIR

        // Route update - update dokumen
        Route::put('master-dokumen-peninjauan/{id}', [MasterDokumentPeninjauanController::class, 'update'])->name('master-dokumen-peninjauan.update');

        // Route destroy - hapus dokumen
        Route::delete('master-dokumen-peninjauan/{id}', [MasterDokumentPeninjauanController::class, 'destroy'])->name('master-dokumen-peninjauan.destroy');

        // Route show - detail dokumen
        Route::get('master-dokumen-peninjauan/{id}', [MasterDokumentPeninjauanController::class, 'show'])->name('master-dokumen-peninjauan.show');


        //CEMENUHAN CAPAIAN PEMBELAJARAN ADMIN
        Route::controller(CplBpmController::class)->group(function () {
            // Read
            Route::get('/cpl-bpm', 'index')->name('cpl-bpm');

            // Create
            Route::get('/cpl-bpm/create', 'create')->name('cpl-bpm.create');
            Route::post('/cpl-bpm', 'store')->name('cpl-bpmStore');

            // Update
            Route::get('/cpl-bpm/{cplBpm}/edit', 'edit')->name('cpl-bpm.edit');
            Route::put('/cpl-bpm/{cplBpm}', 'update')->name('cpl-bpm.update');
            Route::delete('/cpl-bpm/{id}', [CplBpmController::class, 'destroy'])->name('cpl-bpm.destroy');



            // Export routes
            Route::get('cpl-bpm/export/excel', [CplBpmController::class, 'exportExcel'])->name('cpl-bpm.export-excel');
            Route::get('cpl-bpm/export/pdf', [CplBpmController::class, 'exportPdf'])->name('cpl-bpm.export-pdf');
        });

        Route::controller(MasterCPLadminController::class)->group(function () {
            // Read
            Route::get('/master-cpl', 'index')->name('master-cpl');

            // Create
            Route::get('/master-cpl/create', 'create')->name('master-cpl.create');
            Route::post('/master-cpl', 'store')->name('master-cplStore');

            // Export routes - PINDAHKAN KE ATAS SEBELUM ROUTES DENGAN PARAMETER
            Route::get('/master-cpl/export/excel', 'exportExcel')->name('master-cpl.export-excel');
            Route::get('/master-cpl/export/pdf', 'exportPdf')->name('master-cpl.export-pdf');

            // Update
            Route::get('/master-cpl/{masterCpl}/edit', 'edit')->name('master-cpl.edit');
            Route::put('/master-cpl/{masterCpl}', 'update')->name('master-cpl.update');

            // Delete
            Route::delete('/master-cpl/{masterCpl}', 'destroy')->name('master-cpl.destroy');
        });

        // RATA-RATA IPK ADMIN BPM
        Route::get('RataIpk', [RataIpkController::class, 'index'])->name('RataIpk');
        Route::get('RataIpk/create', [RataIpkController::class, 'create'])->name('RataIpk.create');
        Route::get('RataIpk/export/excel', [RataIpkController::class, 'exportExcel'])->name('RataIpk.exportExcel');
        Route::get('RataIpk/export/pdf', [RataIpkController::class, 'exportPDF'])->name('RataIpk.exportPDF');
        Route::get('RataIpk/{id}', [RataIpkController::class, 'show'])->name('RataIpk.show');
        Route::get('RataIpk/{id}/edit', [RataIpkController::class, 'edit'])->name('RataIpk.edit');
        Route::post('RataIpk', [RataIpkController::class, 'store'])->name('RataIpk.store');
        Route::put('RataIpk/{id}', [RataIpkController::class, 'update'])->name('RataIpk.update');
        Route::delete('RataIpk/{id}', [RataIpkController::class, 'destroy'])->name('RataIpk.destroy');





        //MENU ADMIN VALIDASI KARYA MAHASISWA
        // Route::get('validasi_Karyamhs', [KaryaMhsValidateController::class, 'index'])->name('validasi_Karyamhs');
        Route::get('karyaMhs-valid', [KaryaMhsValidateController::class, 'validateDokumen'])->name('karyaMhs-valid');



        //MENU REKROTAT

        //MENU DOKUMEN KEBIJAKAN REKTORAT
        // MENU REKTORAT
        // Resource routes
        Route::get('dok-rek', [DokRekController::class, 'index'])->name('dok-rek');

        // Resource routes
        Route::resource('dok-rek', DokRekController::class)->except(['index']);

        // Custom routes
        Route::get('dok-rek-create', [DokRekController::class, 'create'])->name('dok-rekCreate');
        Route::post('dok-rek/search', [DokRekController::class, 'search'])->name('dok-rek.search');
        Route::post('dok-rek/{dokRek}/update-status', [DokRekController::class, 'updateStatus'])->name('dok-rek.updateStatus');


        // Export routes (letakkan sebelum resource routes untuk menghindari konflik)
        Route::get('dok-rek/export/excel', [DokRekController::class, 'exportExcel'])->name('dok-rek.exportExcel');
        Route::get('dok-rek/export/pdf', [DokRekController::class, 'exportPdf'])->name('dok-rek.exportPdf');
        Route::get('dok-rek/validate/', [DokRekController::class, 'validateDokumen'])->name('valid-rek');
        // ===== TAMBAHAN BARU: ADMIN VALIDATION ROUTES =====
        // Admin quick validation routes
        Route::post('dok-rek/{dokRek}/approve', [DokRekController::class, 'approve'])->name('dok-rek.approve');
        Route::post('dok-rek/{dokRek}/reject', [DokRekController::class, 'reject'])->name('dok-rek.reject');
        // Sync route
        Route::post('dok-rek/sync', [DokRekController::class, 'sync'])->name('dok-rek.sync');



        //Dok penetapan Admin
        Route::get('dok-kebijakan', [DokKebijakanController::class, 'index'])->name('dok-kebijakan');
        Route::get('dok-kebijakan/create', [DokKebijakanController::class,  'create'])->name('dok-kebijakanCreate');
        Route::post('dok-kebijakan/store', [DokKebijakanController::class,  'store'])->name('dok-kebijakanStore');
        Route::get('valid-dokkebijakan/validate/', [DokKebijakanController::class, 'validateDokumen'])->name('valid-dokkebijakan');

        // Route::get('validasi-prestasi', [ValidasiPrestasiController::class, 'index'])->name('validasi-prestasi');

        Route::prefix('rektorat/master-dokumen')->name('rektorat.master-dokumen.')->group(function () {
            Route::get('/', [App\Http\Controllers\MasterDokumenRektoratController::class, 'index'])->name('index');
            Route::get('/{id}/view', [App\Http\Controllers\MasterDokumentsController::class, 'viewFile'])->name('view');
            Route::get('/{id}/download', [App\Http\Controllers\MasterDokumentsController::class, 'downloadFile'])->name('download');
        });

        //PEMENUHAN CAPAIAN PEMBELAJARAN
        // Grup route untuk Pemenuhan capaian pembelajaran Rektorat
        Route::controller(TargetRekController::class)->group(function () {
            // Read
            Route::get('/target-rek', 'index')->name('target-rek');

            // Create
            Route::get('/target-rek/create', 'create')->name('target-rek.create');
            Route::post('/target-rek', 'store')->name('target-rekStore');

            // Update
            Route::get('/target-rek/{targetRek}/edit', 'edit')->name('target-rek.edit');
            Route::put('/target-rek/{targetRek}', 'update')->name('target-rek.update');

            // Delete
            // Di dalam grup route:
            Route::delete('/target-rek/{targetRek}', [TargetRekController::class, 'destroy'])->name('target-rek.destroy'); // Hapus titik koma ganda

            // Export routes
            Route::get('target-rek/export/excel', [TargetRekController::class, 'exportExcel'])->name('target-rek.export-excel');
            Route::get('target-rek/export/pdf', [TargetRekController::class, 'exportPdf'])->name('target-rek.export-pdf');
        });

        //MENU FAKULTAS
        // Grup route untuk Fakultas buku kurikulum
        Route::get('valid-buku-Kurikulum', [ValidateBukuKurikulumController::class, 'index'])->name('valid-buku-Kurikulum');
        Route::get('/valid-buku-kurikulum', [ValidateBukuKurikulumController::class, 'validBukuKurikulum'])->name('valid-bukuKurikulum');
        // Route::get('valid-bukuKurikulum/validate/', [ValidateBukuKurikulumController::class, 'validateDokumen'])->name('valid-bukuKurikulum');


        //Pemenuhan pencapaian pembelajaran fakultas
        // MENU FAKULTAS
        //Dok pendidikan Fakultas
        // Route::get('target-fakul', [TargetFakulController::class, 'index'])->name('target-fakul');
        // Route::get('target-fakul/create', [TargetFakulController::class, 'create'])->name('target-fakul.create');

        Route::controller(TargetFakulController::class)->group(function () {
            // Read
            Route::get('/target-fakul', 'index')->name('target-fakul');

            // Create
            Route::get('/target-fakul/create', 'create')->name('target-fakul.create');
            Route::post('/target-fakul', 'store')->name('dok-rekStore');

            // Update
            Route::get('/target-fakul/{targetFakul}/edit', 'edit')->name('target-fakul.edit');
            Route::put('/target-fakul/{targetFakul}', 'update')->name('target-fakul.update');

            // Delete
            // Di dalam grup route:
            Route::delete('/target-fakul/{targetFakul}', [TargetFakulController::class, 'destroy'])->name('target-fakul.destroy'); // Hapus titik koma ganda

            // Export routes
            Route::get('target-fakul/export/excel', [TargetFakulController::class, 'exportExcel'])->name('target-fakul.export-excel');
            Route::get('target-fakul/export/pdf', [TargetFakulController::class, 'exportPdf'])->name('target-fakul.export-pdf');
        });


        //VALIDASI PENINJAUAN KURIKULUM FAKULTAS
        Route::get('valid-peninjauanKurikulum', [ValidatePeninjauanKurikulumController::class, 'index'])->name('valid-peninjauan-Kurikulum');
        Route::get('valid-peninjauanKurikulum/validate/', [ValidatePeninjauanKurikulumController::class, 'validateDokumen'])->name('valid-peninjauanKurikulum');



        //MENU PRODI FTI
        //MASTER DOKUMEN BUKU KURIKULUM DAN MASTER PENINJAUAN KURIKULUM

        Route::get('prodi/master-dokumen-buku', [MasterDokumentBukuRektoratController::class, 'indexProdi'])->name('prodi.master-dokumen-buku');
        // Untuk file view
        Route::get('prodi/master-dokumen-buku/{id}/view', [MasterDokumentBukuRektoratController::class, 'viewFile'])->name('master-dokumen-buku.view');

        // Untuk file download
        Route::get('prodi/master-dokumen-buku/{id}/download', [MasterDokumentBukuRektoratController::class, 'downloadFile'])->name('master-dokumen-buku.download');






        //Profil Lulusan
        Route::prefix('prodi-fti')->group(function () {
            Route::get('/', [PlFtiController::class, 'index'])->name('prodi-fti');
            Route::get('/create', [PlFtiController::class, 'create'])->name('prodi-plCreate');
            Route::post('/store', [PlFtiController::class, 'store'])->name('prodi-plStore');
            Route::get('/edit/{id}', [PlFtiController::class, 'edit'])->name('prodi-plEdit');
            Route::put('/update/{id}', [PlFtiController::class, 'update'])->name('prodi-plUpdate');
            Route::delete('/destroy/{id}', [PlFtiController::class, 'destroy'])->name('prodi-plDestroy');
        });




        //CPL Prodi
        Route::get('plprodi-fti', [CplFtiController::class, 'index'])->name('plprodi-fti');

        //Buku Kurikulum Prodi
        //MENU BUKU KURIKULUM FTI
        Route::get('buku-kurikulumfti', [BukuKurikulumController::class, 'index'])->name('buku-kurikulumfti');
        Route::get('buku-kurikulumfti/create', [BukuKurikulumController::class, 'create'])->name('buku-kurikulumftiCreate');




        Route::get('prodi/master-dokumen-peninjauan', [MasterDokumentPeninjauanController::class, 'indexProdi'])->name('prodi.master-dokumen-peninjauan');


        //VALIDASI KARYA MAHASISWA
        //prestasi mahasiswa
        Route::get('valid-prestasimhs/', [ValidasiPrestasiController::class, 'index'])->name('valid-prestasimhs');
        Route::get('valid-prestasimhs/validate/{id}', [ValidasiPrestasiController::class, 'validateDokumen'])->name('validasi-prestasimhs');
        Route::post('valid-prestasimhs/proses-validasi/{id}', [ValidasiPrestasiController::class, 'validasiPrestasi'])->name('valid-prestasimhs.validasi');


        //VALIDASI KARYA MAHASISWA
        Route::get('valid-serkom', [ValidasiSerkomController::class, 'index'])->name('valid-serkom');
        Route::get('valid-serkom/validate/{id}', [ValidasiSerkomController::class, 'validateDokumen'])->name('validasi-serkom');
        Route::post('valid-serkom/proses-validasi/{id}', [ValidasiSerkomController::class, 'validasiSerkom'])->name('valid-serkom.validasi');




        //VALIDASI Data Karya Mahasiswa
        Route::get('valid-mhsHki', [ValidasiMhsHkiController::class, 'index'])->name('valid-mhsHki');
        Route::get('valid-mhsHki/validate/{id}', [ValidasiMhsHkiController::class, 'validateDokumen'])->name('validasi-mhsHki');
        Route::post('valid-mhsHki/proses-validasi/{id}', [ValidasiMhsHkiController::class, 'validasiHKI'])->name('valid-mhsHki.validasi');




        //Publikasi Mahasiswa
        Route::get('valid-publikasi', [ValidasiPublikasiController::class, 'index'])->name('valid-publikasi');
        Route::get('valid-publikasi/validate/{id}', [ValidasiPublikasiController::class, 'validateDokumen'])->name('validasi-publikasi');
        Route::post('valid-publikasi/proses-validasi/{id}', [ValidasiPublikasiController::class, 'validasiPublikasi'])->name('valid-publikasi.validasi');


        //Publikasi Mahasiswa
        Route::get('valid-karyaAdopsi', [ValidasiKaryaAdopsiController::class, 'index'])->name('valid-karyaAdopsi');
        Route::get('valid-karyaAdopsi/validate/{id}', [ValidasiKaryaAdopsiController::class, 'validateDokumen'])->name('validasi-karyaAdopsi');
        Route::post('valid-karyaAdopsi/proses-validasi/{id}', [ValidasiKaryaAdopsiController::class, 'validasiMahasiswaAdop'])->name('valid-karyaAdopsi.validasi');



        //MENU MEMENUHAN CAPAIAN PEMBELAJARAN FTI
        //Memenuhi pencapaian pembelajaran
        Route::controller(CpProdiController::class)->group(function () {
            // Read
            Route::get('/cp-prodi-fti', 'index')->name('cp-prodi-fti');

            // Create
            Route::get('/cp-prodifti/create', 'create')->name('cp-prodiftiCreate');
            Route::post('/cp-prodi-fti', 'store')->name('cp-prodi-ftiStore');

            // Update
            Route::get('/cp-prodi-fti/{cplProdi}/edit', 'edit')->name('cp-prodi-fti.edit');
            Route::put('/cp-prodi-fti/{cplProdi}', 'update')->name('cp-prodi-fti.update');

            Route::delete('/cp-prodi-fti/{cplProdi}', 'destroy')->name('cp-prodi-fti.destroy');


            // Export routes
            Route::get('cp-prodi-fti/export/excel', [CpProdiController::class, 'exportExcel'])->name('cp-prodi-fti.export-excel');
            Route::get('cp-prodi-fti/export/pdf', [CpProdiController::class, 'exportPdf'])->name('cp-prodi-fti.export-pdf');
        });


        //MENU PENINJAUAN KURIKULUM FTI
        //Peninjauan Kurikulum
        Route::get('peninjauan-fti', [PeninjauanKurikulumController::class, 'index'])->name('peninjauan-fti');
        Route::get('peninjauan-fti/create', [PeninjauanKurikulumController::class, 'create'])->name('peninjauan-ftiCreate');


        // MENU SERTIFIKASI KOMPETENSI MAHASISWA FTI
        //setifikasi kompetensi mahasiswa FTI
        Route::resource('karya-mahasiswa-fti', KaryaMhsFtiController::class, ['parameters' => ['karya-mahasiswa-fti' => 'karyaMahasiswa']]);

        Route::get('/karya-mahasiswa-fti/export/excel', [KaryaMhsFtiController::class, 'exportExcel'])->name('karya-mahasiswa-fti.export-excel');
        Route::get('/karya-mahasiswa-fti/export/pdf', [KaryaMhsFtiController::class, 'exportPdf'])->name('karya-mahasiswa-fti.export-pdf');

        //setifikasi kompetensi mahasiswa FTI
        // Tambahkan route alias
        // Route::get('/prestasi-mahasiswa-fti', [PrestasiMhsFtiController::class, 'index'])->name('prestasi-mahasiswa-fti');



        Route::controller(PrestasiMhsFtiController::class)->group(function () {
            // Read
            Route::get('/prestasi-mahasiswa-fti', 'index')->name('prestasi-mahasiswa-fti');

            // Create
            Route::get('/prestasi-mahasiswa-fti/create', 'create')->name('prestasi-mahasiswa-fti.create');
            Route::post('/prestasi-mahasiswa-fti', 'store')->name('prestasi-mahasiswa-fti.store');

            // Update
            Route::get('/prestasi-mahasiswa-fti/{prestasiMahasiswa}/edit', 'edit')->name('prestasi-mahasiswa-fti.edit');
            Route::put('/prestasi-mahasiswa-fti/{prestasiMahasiswa}', 'update')->name('prestasi-mahasiswa-fti.update');

            // Delete
            // Di dalam grup route:
            Route::delete('/prestasi-mahasiswa-fti/{prestasiMahasiswa}', [PrestasiMhsFtiController::class, 'destroy'])->name('prestasi-mahasiswa-fti.destroy'); // Hapus titik koma ganda

            // Export routes
            Route::get('prestasi-mahasiswa-fti/export/excel', [PrestasiMhsFtiController::class, 'exportExcel'])->name('prestasi-mahasiswa-fti.export-excel');
            Route::get('prestasi-mahasiswa-fti/export/pdf', [PrestasiMhsFtiController::class, 'exportPdf'])->name('prestasi-mahasiswa-fti.export-pdf');
        });

        Route::controller(PublikasiMhsFtiController::class)->group(function () {
            // Read
            Route::get('/publikasi-mahasiswa-fti', 'index')->name('publikasi-mahasiswa-fti');

            // Create
            Route::get('/publikasi-mahasiswa-fti/create', 'create')->name('publikasi-mahasiswa-fti.create');
            Route::post('/publikasi-mahasiswa-fti', 'store')->name('publikasi-mahasiswa-fti.store');

            // Update
            Route::get('/publikasi-mahasiswa-fti/{publikasiMahasiswa}/edit', 'edit')->name('publikasi-mahasiswa-fti.edit');
            Route::put('/publikasi-mahasiswa-fti/{publikasiMahasiswa}', 'update')->name('publikasi-mahasiswa-fti.update');

            // Delete
            // Di dalam grup route:
            Route::delete('/publikasi-mahasiswa-fti/{publikasiMahasiswa}', [PublikasiMhsFtiController::class, 'destroy'])->name('publikasi-mahasiswa-fti.destroy'); // Hapus titik koma ganda

            // Export routes
            Route::get('publikasi-mahasiswa-fti/export/excel', [PublikasiMhsFtiController::class, 'exportExcel'])->name('publikasi-mahasiswa-fti.export-excel');
            Route::get('publikasi-mahasiswa-fti/export/pdf', [PublikasiMhsFtiController::class, 'exportPdf'])->name('publikasi-mahasiswa-fti.export-pdf');
        });

        Route::controller(MahasiswaHkiFtiController::class)->group(function () {
            // Read
            Route::get('/mahasiswa-hki-fti', 'index')->name('mahasiswa-hki-fti');

            // Create
            Route::get('/mahasiswa-hki-fti/create', 'create')->name('mahasiswa-hki-fti.create');
            Route::post('/mahasiswa-hki-fti', 'store')->name('mahasiswa-hki-fti.store');

            // Update
            Route::get('/mahasiswa-hki-fti/{mahasiswaHki}/edit', 'edit')->name('mahasiswa-hki-fti.edit');
            Route::put('/mahasiswa-hki-fti/{mahasiswaHki}', 'update')->name('mahasiswa-hki-fti.update');

            // Delete
            // Di dalam grup route:
            Route::delete('/mahasiswa-hki-fti/{mahasiswaHki}', [MahasiswaHkiFtiController::class, 'destroy'])->name('mahasiswa-hki-fti.destroy'); // Hapus titik koma ganda

            // Export routes
            Route::get('mahasiswa-hki-fti/export/excel', [MahasiswaHkiFtiController::class, 'exportExcel'])->name('mahasiswa-hki-fti.export-excel');
            Route::get('mahasiswa-hki-fti/export/pdf', [MahasiswaHkiFtiController::class, 'exportPdf'])->name('mahasiswa-hki-fti.export-pdf');
        });

        Route::controller(MahasiswadiadopFtiController::class)->group(function () {
            // Read
            Route::get('/mahasiswa-diadopsi-fti', 'index')->name('mahasiswa-diadopsi-fti');

            // Create
            Route::get('/mahasiswa-diadopsi-fti/create', 'create')->name('mahasiswa-diadopsi-fti.create');
            Route::post('/mahasiswa-diadopsi-fti', 'store')->name('mahasiswa-diadopsi-fti.store');

            // Update
            Route::get('/mahasiswa-diadopsi-fti/{mahasiswadiadopsi}/edit', 'edit')->name('mahasiswa-diadopsi-fti.edit');
            Route::put('/mahasiswa-diadopsi-fti/{mahasiswadiadopsi}', 'update')->name('mahasiswa-diadopsi-fti.update');

            // Delete
            // Di dalam grup route:
            Route::delete('/mahasiswa-diadopsi-fti/{mahasiswadiadopsi}', [MahasiswadiadopFtiController::class, 'destroy'])->name('mahasiswa-diadopsi-fti.destroy'); // Hapus titik koma ganda

            // Export routes
            Route::get('mahasiswa-diadopsi-fti/export/excel', [MahasiswadiadopFtiController::class, 'exportExcel'])->name('mahasiswa-diadopsi-fti.export-excel');
            Route::get('mahasiswa-diadopsi-fti/export/pdf', [MahasiswadiadopFtiController::class, 'exportPdf'])->name('mahasiswa-diadopsi-fti.export-pdf');
        });

        Route::controller(MahasiswaLainnyaFtiController::class)->group(function () {
            // Read
            Route::get('/mahasiswa-lainnya-fti', 'index')->name('mahasiswa-lainnya-fti');

            // Create
            Route::get('/mahasiswa-lainnya-fti/create', 'create')->name('mahasiswa-lainnya-fti.create');
            Route::post('/mahasiswa-lainnya-fti', 'store')->name('mahasiswa-lainnya-fti.store');

            // Update
            Route::get('/mahasiswa-lainnya-fti/{mahasiswalainnya}/edit', 'edit')->name('mahasiswa-lainnya-fti.edit');
            Route::put('/mahasiswa-lainnya-fti/{mahasiswalainnya}', 'update')->name('mahasiswa-lainnya-fti.update');

            // Delete
            // Di dalam grup route:
            Route::delete('/mahasiswa-lainnya-fti/{mahasiswalainnya}', [MahasiswaLainnyaFtiController::class, 'destroy'])->name('mahasiswa-lainnya-fti.destroy'); // Hapus titik koma ganda

            // Export routes
            Route::get('mahasiswa-lainnya-fti/export/excel', [MahasiswaLainnyaFtiController::class, 'exportExcel'])->name('mahasiswa-lainnya-fti.export-excel');
            Route::get('mahasiswa-lainnya-fti/export/pdf', [MahasiswaLainnyaFtiController::class, 'exportPdf'])->name('mahasiswa-lainnya-fti.export-pdf');
        });

        Route::controller(SertifikasikompFtiController::class)->group(function () {
            // Read
            Route::get('/Sertifikasi-komp-fti', 'index')->name('Sertifikasi-komp-fti');

            // Create
            Route::get('/Sertifikasi-komp-fti/create', 'create')->name('Sertifikasi-komp-fti.create');
            Route::post('/Sertifikasi-komp-fti', 'store')->name('Sertifikasi-komp-fti.store');

            // Update
            Route::get('/Sertifikasi-komp-fti/{sertifikasiKomp}/edit', 'edit')->name('Sertifikasi-komp-fti.edit');
            Route::put('/Sertifikasi-komp-fti/{sertifikasiKomp}', 'update')->name('Sertifikasi-komp-fti.update');

            // Delete
            // Di dalam grup route:
            Route::delete('/Sertifikasi-komp-fti/{sertifikasiKomp}', [SertifikasikompFtiController::class, 'destroy'])->name('Sertifikasi-komp-fti.destroy'); // Hapus titik koma ganda

            // Export routes
            Route::get('Sertifikasi-komp-fti/export/excel', [SertifikasikompFtiController::class, 'exportExcel'])->name('Sertifikasi-komp-fti.export-excel');
            Route::get('Sertifikasi-komp-fti/export/pdf', [SertifikasikompFtiController::class, 'exportPdf'])->name('Sertifikasi-komp-fti.export-pdf');
        });


        //Rata-rata Masa tunggu
        Route::get('RataMT-fti', [RataMTController::class, 'index'])->name('RataMT-fti');
        Route::get('RataMT-fti/create', [RataMTController::class, 'create'])->name('RataMT-ftiCreate');


        //Rata-rata Masa tunggu
        Route::get('kesesuaian-fti', [KesesuaianBidangController::class, 'index'])->name('kesesuaian-fti');
        Route::get('kesesuaian-fti/Create', [KesesuaianBidangController::class, 'create'])->name('kesesuaian-ftiCreate');







        //Menu Prodi FEB
        // MENU PRODI FEB

        //Pelaksanaan Prodi FEB
        Route::get('prodi-feb', [CplFebController::class, 'index'])->name('prodi-feb');



        //MENU DOSEN
        // MENU DOSEN
        // CAPAIAN-PEMBELAJARAN
        Route::resource('dosen/rekognisi', RekognisiDosenController::class)->names('dosen.rekognisi');


        // Tambahkan di bawah resource route kamu
        Route::get('dosen/rekognisi/export-excel', [App\Http\Controllers\RekognisiDosenController::class, 'exportExcel'])->name('dosen.rekognisi.export-excel');

        Route::get('dosen/rekognisi/export-pdf', [App\Http\Controllers\RekognisiDosenController::class, 'exportPDF'])->name('dosen.rekognisi.export-pdf');




        // MENU SERTIFIKASI KOMPETENSI MAHASISWA FTI
        //setifikasi kompetensi mahasiswa FTI
        // Route::get('karya-dosen', [KaryaDosenController::class, 'index'])->name('karya-dosen');
        // Route::get('karya-dosen/create', [KaryaDosenController::class, 'create'])->name('karya-dosen.create');
        // Route::post('karya-dosen', [KaryaDosenController::class, 'store'])->name('karya-dosen.store');

        Route::get('karya-dosen', [KaryaDosenController::class, 'index'])->name('karya-dosen.index');
        Route::get('karya-dosen/create', [KaryaDosenController::class, 'create'])->name('karya-dosen.create');
        Route::post('karya-dosen', [KaryaDosenController::class, 'store'])->name('karya-dosen.store');
        Route::get('karya-dosen/{id}', [KaryaDosenController::class, 'show'])->name('karya-dosen.show');
        Route::get('karya-dosen/{id}/edit', [KaryaDosenController::class, 'edit'])->name('karya-dosen.edit');
        Route::put('karya-dosen/{id}', [KaryaDosenController::class, 'update'])->name('karya-dosen.update');
        Route::delete('karya-dosen/{id}', [KaryaDosenController::class, 'destroy'])->name('karya-dosen.destroy');

        // Route tambahan untuk export dan download
        Route::get('karya-dosen/export/excel', [KaryaDosenController::class, 'exportExcel'])->name('karya-dosen.export-excel');
        Route::get('karya-dosen/export/pdf', [KaryaDosenController::class, 'exportPDF'])->name('karya-dosen.export-pdf');
        Route::get('karya-dosen/{id}/download', [KaryaDosenController::class, 'downloadFile'])->name('karya-dosen.download');


        // MENU SERTIFIKASI KOMPETENSI MAHASISWA FTI
        //setifikasi kompetensi mahasiswa FTI
        Route::get('karya-mahasiswa-fti', [KaryaMhsFtiController::class, 'index'])->name('karya-mahasiswa-fti');
        Route::get('karya-mahasiswa-fti/create', [KaryaMhsFtiController::class, 'create'])->name('karya-mahasiswa-fti-Create');


        // MENU DOSEN - CAPAIAN PEMBELAJARAN DOSEN
        Route::get('/cpl-dosen', [CplDosenController::class, 'index'])->name('cpl-dosen');
        Route::get('/cpl-dosen/create', [CplDosenController::class, 'create'])->name('cpl-dosen.create');
        Route::post('/cpl-dosen', [CplDosenController::class, 'store'])->name('cpl-dosen.store');

        Route::get('/cpl-dosen/{cplDosen}/edit', [CplDosenController::class, 'edit'])->name('cpl-dosen.edit');
        Route::put('/cpl-dosen/{cplDosen}', [CplDosenController::class, 'update'])->name('cpl-dosen.update');
        Route::delete('/cpl-dosen/{cplDosen}', [CplDosenController::class, 'destroy'])->name('cpl-dosen.destroy');

        // File/dokumen
        Route::get('/cpl-dosen/download/{cplDosen}', [CplDosenController::class, 'downloadDocument'])->name('cpl-dosen.download');
        Route::delete('/cpl-dosen/{cplDosen}/delete-document', [CplDosenController::class, 'deleteDocument'])->name('cpl-dosen.delete-document');

        // Export
        Route::get('cpl-dosen/view/{cplDosen}', [CplDosenController::class, 'viewDocument'])->name('cpl-dosen.view');
        Route::get('/cpl-dosen/export/excel', [CplDosenController::class, 'exportExcel'])->name('cpl-dosen.export-excel');
        Route::get('/cpl-dosen/export/pdf', [CplDosenController::class, 'exportPdf'])->name('cpl-dosen.export-pdf');
        Route::get('/cpl-dosen/download/{cplDosen}', [CplDosenController::class, 'downloadDocument'])->name('cpl-dosen.download');


        // MENU ADMIN USER

        //MENU user
        Route::get('user', [UserController::class, 'index'])->name('user');
        Route::get('user/create', [UserController::class, 'create'])->name('userCreate');
        Route::post('user/store', [UserController::class, 'store'])->name('userStore');
        Route::get('user/edit/{id}', [UserController::class, 'edit'])->name('userEdit');
        Route::post('user/update/{id}', [UserController::class, 'update'])->name('userUpdate');
        Route::delete('user/destroy/{id}', [UserController::class, 'destroy'])->name('userDestroy');
        Route::get('user/excel', [UserController::class, 'excel'])->name('userExcel');
        Route::get('user/pdf', [UserController::class, 'pdf'])->name('userPdf');
    }

);
