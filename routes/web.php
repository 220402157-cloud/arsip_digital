<?php

// routes/web.php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\IjazahController;
use App\Http\Controllers\NilaiSiswaController;
use App\Http\Controllers\BankSoalController;
use App\Http\Controllers\ArsipguruController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\JenisController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\KatagoriController;
use Illuminate\Support\Facades\File;


Route::get('/', [HomeController::class, 'index'])->name('home')->middleware('auth');

Route::get('/home', [HomeController::class, 'index'])->name('home');

Auth::routes();
  
/*------------------------------------------
--------------------------------------------
All Admin Routes List
--------------------------------------------
--------------------------------------------*/
Route::middleware(['auth', 'user-access:admin'])->group(function () {

Route::get('admin/index', [HomeController::class, 'index'])->name('admin.home');
Route::get('/admin/surat_masuk', [SuratMasukController::class, 'index'])->name('surat_masuk');;
Route::post('/admin/surat_masuk', [SuratMasukController::class, 'store'])->name('surat_masuk.store');
Route::get('/admin/surat_masuk/{id}/edit', [SuratMasukController::class, 'edit'])->name('surat_masuk.edit');
Route::put('/admin/surat_masuk/{id}', [SuratMasukController::class, 'update'])->name('surat_masuk.update');
Route::delete('/admin/surat_masuk/{id}', [SuratMasukController::class, 'destroy'])->name('surat_masuk.delete');

Route::get('/admin/surat_keluar', [SuratKeluarController::class, 'index'])->name('surat_keluar');
Route::post('/admin/surat_keluar', [SuratKeluarController::class, 'store'])->name('surat_keluar.store');
Route::get('/admin/surat_keluar/{id}/edit', [SuratKeluarController::class, 'edit'])->name('surat_keluar.edit');
Route::put('/admin/surat_keluar/{id}', [SuratKeluarController::class, 'update'])->name('surat_keluar.update');
Route::delete('/admin/surat_keluar/{id}', [SuratKeluarController::class, 'destroy'])->name('surat_keluar.delete');

Route::get('/admin/ijazah_skhu', [IjazahController::class, 'index'])->name('ijazah_skhu');
Route::post('/admin/ijazah_skhu', [IjazahController::class, 'store'])->name('ijazah_skhu.store');
Route::get('/admin/ijazah_skhu/{id}/edit', [IjazahController::class, 'edit'])->name('ijazah_skhu.edit');
Route::put('/admin/ijazah_skhu/{id}', [IjazahController::class, 'update'])->name('ijazah_skhu.update');
Route::delete('/admin/ijazah_skhu/{id}', [IjazahController::class, 'destroy'])->name('ijazah_skhu.delete');

Route::get('/admin/nilai_siswa', [NilaiSiswaController::class, 'index'])->name('nilai_siswa');
Route::post('/admin/nilai_siswa', [NilaiSiswaController::class, 'store'])->name('nilai_siswa.store');
Route::get('/admin/nilai_siswa/{id}/edit', [NilaiSiswaController::class, 'edit'])->name('nilai_siswa.edit');
Route::put('/admin/nilai_siswa/{id}', [NilaiSiswaController::class, 'update'])->name('nilai_siswa.update');
Route::delete('/admin/nilai_siswa/{id}', [NilaiSiswaController::class, 'destroy'])->name('nilai_siswa.delete');

Route::get('/admin/bank_soal', [BankSoalController::class, 'index'])->name('bank_soal');
Route::post('/admin/bank_soal', [BankSoalController::class, 'store'])->name('bank_soal.store');
Route::get('/admin/bank_soal/{id}/edit', [BankSoalController::class, 'edit'])->name('bank_soal.edit');
Route::put('/admin/bank_soal/{id}', [BankSoalController::class, 'update'])->name('bank_soal.update');
Route::delete('/admin/bank_soal/{id}', [BankSoalController::class, 'destroy'])->name('bank_soal.delete');

Route::get('/admin/arsip_guru', [ArsipGuruController::class, 'index'])->name('arsip_guru');
Route::post('/admin/arsip_guru', [ArsipGuruController::class, 'store'])->name('arsip_guru.store');
Route::get('/admin/arsip_guru/{id}/edit', [ArsipGuruController::class, 'edit'])->name('arsip_guru.edit');
Route::put('/admin/arsip_guru/{id}', [ArsipGuruController::class, 'update'])->name('arsip_guru.update');
Route::delete('/admin/arsip_guru/{id}', [ArsipGuruController::class, 'destroy'])->name('arsip_guru.delete');


Route::get('/master', [MasterController::class, 'index'])->name('master.index');

// Tampilkan data roles
Route::get('/tbguru', [RolesController::class, 'index'])->name('tbguru.index');

// Form tambah roles
Route::get('/tbguru/create', [RolesController::class, 'create'])->name('tbguru.create');

// 🔹 Route untuk menambah data  roles(POST)
Route::post('/tbguru', [RolesController::class, 'store'])->name('tbguru.store');

// Update data roles
Route::put('/tbguru/{id}', [RolesController::class, 'update'])->name('tbguru.update');

// Hapus data roles
Route::delete('/tbguru/{id}', [RolesController::class, 'destroy'])->name('tbguru.destroy');

// Tampilkan data Users
Route::get('/tbpelajaran', [UsersController::class, 'index'])->name('tbpelajaran.index');

// Form tambah Users
Route::get('/tbpelajaran/create', [UsersController::class, 'create'])->name('tbpelajaran.create');

// 🔹 Route untuk menambah data Users(POST)
Route::post('/tbpelajaran', [UsersController::class, 'store'])->name('tbpelajaran.store');

// Update data Users
Route::put('/tbpelajaran/{id}', [UsersController::class, 'update'])->name('tbpelajaran.update');

// Hapus data Users
Route::delete('/tbpelajaran/{id}', [UsersController::class, 'destroy'])->name('tbpelajaran.destroy');

// Tampilkan data Jenis kelamin
Route::get('/tbjenis', [JenisController::class, 'index'])->name('tbjenis.index');

// Form tambah Jenis kelamin
Route::get('/tbjenis/create', [JenisController::class, 'create'])->name('tbjenis.create');

// 🔹 Route untuk menambah data  Jenis kelamin(POST)
Route::post('/tbjenis', [JenisController::class, 'store'])->name('tbjenis.store');

// Update data  Jenis kelamin
Route::put('/tbjenis/{id}', [JenisController::class, 'update'])->name('tbjenis.update');

// Hapus data Jenis kelamin
Route::delete('/tbjenis/{id}', [JenisController::class, 'destroy'])->name('tbjenis.destroy');

// Tampilkan data Settings
Route::get('/tbsiswa', [SettingsController::class, 'index'])->name('tbsiswa.index');

// Form tambah Settings
Route::get('/tbsiswa/create', [SettingsController::class, 'create'])->name('tbsiswa.create');

// 🔹 Route untuk menambah data Settings (POST)
Route::post('/tbsiswa', [SettingsController::class, 'store'])->name('tbsiswa.store');

// Update data Settings
Route::put('/tbsiswa/{id}', [SettingsController::class, 'update'])->name('tbsiswa.update');

// Hapus data Settings
Route::delete('/tbsiswa/{id}', [SettingsController::class, 'destroy'])->name('tbsiswa.destroy');

// Tampilkan data roles
Route::get('/tbkelas', [KelasController::class, 'index'])->name('tbkelas.index');

// Form tambah roles
Route::get('/tbkelas/create', [ KelasController::class, 'create'])->name('tbkelas.create');

// 🔹 Route untuk menambah data  roles(POST)
Route::post('/tbkelas', [KelasController::class, 'store'])->name('tbkelas.store');

// Update data roles
Route::put('/tbkelas/{id}', [KelasController::class, 'update'])->name('tbkelas.update');
// Hapus data Settings
Route::delete('/tbkelas/{id}', [KelasController::class, 'destroy'])->name('tbkelas.destroy');

// Tampilkan data 
Route::get('/tbsemester', [SemesterController::class, 'index'])->name('tbsemester.index');

// Form tambah roles
Route::get('/tbsemester/create', [ SemesterController::class, 'create'])->name('tbsemester.create');

// 🔹 Route untuk menambah data  roles(POST)
Route::post('/tbsemester', [SemesterController::class, 'store'])->name('tbsemester.store');

// Update data roles
Route::put('/tbsemester/{id}', [SemesterController::class, 'update'])->name('tbsemester.update');
// Hapus data Settings
Route::delete('/tbsemester/{id}', [SemesterController::class, 'destroy'])->name('tbsemester.destroy');

// Tampilkan data katagori
Route::get('/tbkatagori', [KatagoriController::class, 'index'])->name('tbkatagori.index');

// Form tambah roles
Route::get('/tbkatagori/create', [ KatagoriController::class, 'create'])->name('tbkatagori.create');

// 🔹 Route untuk menambah data  roles(POST)
Route::post('/tbkatagori', [KatagoriController::class, 'store'])->name('tbkatagori.store');

// Update data roles
Route::put('/tbkatagori/{id}', [KatagoriController::class, 'update'])->name('tbkatagori.update');
// Hapus data Settings
Route::delete('/tbkatagori/{id}', [KatagoriController::class, 'destroy'])->name('tbkatagori.destroy');



// Halaman utama (users)
Route::get('/master_apps', [UsersController::class, 'index'])->name('users');
Route::delete('/master_apps/{id}', [UsersController::class, 'destroy'])->name('master_apps.delete');




});
  
/*------------------------------------------
--------------------------------------------
All Admin Routes List
--------------------------------------------
--------------------------------------------*/
Route::middleware(['auth', 'user-access:kepala'])->group(function () {
  
    Route::get('/kepala/index', [HomeController::class, 'index'])->name('admin.home');
    Route::get('/kepala/surat_masuk', [SuratMasukController::class, 'index'])->name('surat_masuk');
    Route::get('/kepala/surat_keluar', [SuratKeluarController::class, 'index'])->name('surat_keluar');
    Route::get('/kepala/ijazah_skhu', [IjazahController::class, 'index'])->name('ijazah_skhu');
    Route::get('/kepala/nilai_siswa', [NilaiSiswaController::class, 'index'])->name('nilai_siswa');
    Route::get('/kepala/bank_soal', [BankSoalController::class, 'index'])->name('kepala.bank_soal');
    Route::get('/kepala/arsip_guru', [ArsipGuruController::class, 'index'])->name('arsip_guru');
    Route::put('/surat-masuk/{id}/validasi', [SuratMasukController::class, 'validasi'])->name('surat_masuk.validasi');
    Route::put('/surat-masuk/{id}/tolak', [SuratMasukController::class, 'tolak'])->name('surat_masuk.tolak');
    Route::put('/surat-keluar/{id}/validasi', [SuratKeluarController::class, 'validasi'])->name('surat_keluar.validasi');
    Route::put('/surat-keluar/{id}/tolak', [SuratKeluarController::class, 'tolak'])->name('surat_Keluar.tolak');
    
});

Route::middleware(['auth', 'user-access:ketua'])
    ->prefix('ketua')
    ->name('ketua.')
    ->group(function () {

    Route::get('/index', [HomeController::class, 'index'])
        ->name('home');

    Route::get('/surat_masuk', [SuratMasukController::class, 'index'])
        ->name('surat_masuk');

    Route::get('/surat_keluar', [SuratKeluarController::class, 'index'])
        ->name('surat_keluar');

    Route::get('/ijazah_skhu', [IjazahController::class, 'index'])
        ->name('ijazah_skhu');

    Route::get('/nilai_siswa', [NilaiSiswaController::class, 'index'])
        ->name('nilai_siswa');

    Route::get('/bank_soal', [BankSoalController::class, 'index'])
        ->name('bank_soal');

    Route::get('/arsip_guru', [ArsipGuruController::class, 'index'])
        ->name('arsip_guru');

    Route::put('/surat-masuk/{id}/validasi', [SuratMasukController::class, 'validasi'])
        ->name('surat_masuk.validasi');

    Route::put('/surat-masuk/{id}/tolak', [SuratMasukController::class, 'tolak'])
        ->name('surat_masuk.tolak');
    Route::put('/surat-keluar/{id}/validasi', [SuratKeluarController::class, 'validasi'])
        ->name('surat_keluar.validasi');

    Route::put('/surat-keluar/{id}/tolak', [SuratKeluarController::class, 'tolak'])
        ->name('surat_keluar.tolak');
});


Route::get('/backup', [BackupController::class, 'show'])->name('backup.index');
Route::get('/backup/run', [BackupController::class, 'runBackup'])->name('backup.run');
    Route::get('/backup/database', function () {
    // Jalankan hanya backup database (lebih cepat)
Artisan::call('backup:run', ['--only-db' => true]);
 $files = Storage::disk('local')->files('laravel-backup');
    $latest = collect($files)->filter(fn($file) => str_ends_with($file, '.zip'))->sortDesc()->first();

    if ($latest) {
        return response()->download(storage_path('app/' . $latest))->deleteFileAfterSend(true);
    }

    return redirect()->back()->with('success', 'Backup berhasil dibuat!');
})->name('backup.database');

Route::get('/backup/download', function () {
    $zip = new ZipArchive;
    $fileName = 'assets_' . now()->format('Ymd_His') . '.zip'; // Contoh hasil: assets_20250730_103015.zip
    $path = storage_path('app\public');
    $zipPath = public_path($fileName);

    if (!File::isDirectory($path)) {
        return response()->json(['error' => 'Directory not found.'], 404);
    }

    $files = File::allFiles($path); // ambil semua file hingga ke subfolder

    if (empty($files)) {
        return response()->json(['error' => 'No files to zip in the directory.'], 404);
    }

    if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
        foreach ($files as $file) {
            $relativePath = str_replace($path . DIRECTORY_SEPARATOR, '', $file->getRealPath());
            $zip->addFile($file->getRealPath(), $relativePath);
        }
        $zip->close();
    } else {
        return response()->json(['error' => 'Failed to create ZIP file.'], 500);
    }

    return response()->download($zipPath)->deleteFileAfterSend(true);
})->name('arsip.download');

