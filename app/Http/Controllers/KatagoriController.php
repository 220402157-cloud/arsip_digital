<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KatagoriController extends Controller
{
    // Menampilkan data kategori
    public function index()
    {
        $katagori = DB::table('tbkatagori')->get();

        return view('master_apps.katagori', [
            'judul' => 'DATA KATAGORI',
            'katagori' => $katagori
        ]);
    }

    // Menyimpan data kategori baru
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_katagori' => 'required|string|max:100',
        ]);

        // Insert ke database
        DB::table('tbkatagori')->insert([
            'nama_katagori' => $validated['nama_katagori'],
        ]);

        return redirect()->back()->with('success', 'Data katagori berhasil ditambahkan.');
    }

    // Mengupdate data kategori
    public function update(Request $request, $id)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_katagori' => 'required|string|max:100',
        ]);

        // Update data
        DB::table('tbkatagori')
            ->where('id', $id)
            ->update([
                'nama_katagori' => $validated['nama_katagori'],
            ]);

        return redirect()->back()->with('success', 'Data katagori berhasil diperbarui.');
    }

    // Menghapus data kategori
    public function destroy($id)
    {
        DB::table('tbkatagori')->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Data katagori berhasil dihapus.');
    }
}
