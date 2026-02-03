<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;

class BackupController extends Controller
{
    // Menampilkan halaman backup
    public function show()
    {
        return view('backup.index');
    }

    // Proses backup database
    public function runBackup()
    {
        // Jalankan backup database (simpan otomatis ke storage/app/laravel/)
        Artisan::call('backup:run --only-db');

        return redirect()->back()->with('success', 'Backup database berhasil dibuat!');
    }

    // Download file backup terbaru
    public function downloadLatest()
    {
        // Gunakan folder default Spatie
        $backupPath = storage_path('app/public/laravel');

        if (!File::exists($backupPath)) {
            return redirect()->back()->with('error', 'Folder backup belum ada.');
        }

        $files = File::files($backupPath);
        if (empty($files)) {
            return redirect()->back()->with('error', 'Tidak ada file backup ditemukan.');
        }

        // Ambil file terbaru
        $latestFile = collect($files)->sortByDesc(fn($file) => $file->getCTime())->first();

        return Response::download($latestFile->getRealPath(), $latestFile->getFilename());
    }
}
