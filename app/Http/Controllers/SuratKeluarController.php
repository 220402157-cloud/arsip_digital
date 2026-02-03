<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuratKeluarController extends Controller
{
    public function index(Request $request)
    {
        $data = DB::table('surat_keluar')
            ->leftJoin('tbkatagori', 'surat_keluar.katagori', '=', 'tbkatagori.id')
            ->select(
                'surat_keluar.*',
                'tbkatagori.nama_katagori'
            )
            ->orderBy('surat_keluar.tanggal_keluar', 'desc') // ✅ DATA TERBARU DI ATAS
            ->get();

        $katagori = DB::table('tbkatagori')->get();

        return view('surat_keluar.list', [
            'judul' => 'DATA ARSIP SURAT KELUAR',
            'data' => $data,
            'katagori' => $katagori,
        ]);
    }

    public function create(Request $request)
    {
        return view('surat_keluar.tambah', [
            'judul' => 'Form Arsip Surat Keluar'
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_keluar' => 'required|date',
            'nomor_surat' => 'required|string',
            'pengirim' => 'required|string',
            'tertuju' => 'required|string',
            'alamat' => 'required|string',
            'perihal' => 'required|string',
            'disposisi' => 'required|string',
            'nama_katagori' => 'required|numeric',
            'foto.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $fotoPaths = [];

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                if ($file->isValid()) {
                    $fotoPaths[] = $file->store('surat_keluar', 'public');
                }
            }
        }

        DB::table('surat_keluar')->insert([
            'tanggal_keluar'=> $validated['tanggal_keluar'],
            'nomor_surat'   => $validated['nomor_surat'],
            'pengirim'      => $validated['pengirim'],
            'tertuju'       => $validated['tertuju'],
            'alamat'        => $validated['alamat'],
            'perihal'       => $validated['perihal'],
            'disposisi'     => $validated['disposisi'],
            'katagori'      => $validated['nama_katagori'], // ✅ disesuaikan
            'foto'          => json_encode($fotoPaths),
        ]);

        return redirect()->route('surat_keluar')
            ->with('success', 'Data surat keluar berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        DB::table('surat_keluar')->where('id', $id)->delete();

        return redirect()->route('surat_keluar')
            ->with('success', 'Data berhasil dihapus.');
    }

    public function edit($id)
    {
        $surat = DB::table('surat_keluar')->where('id', $id)->first();
        $katagori = DB::table('tbkatagori')->get();

        return view('surat_keluar.formedit', compact('surat', 'katagori'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'tanggal_keluar' => 'required|date',
            'nomor_surat' => 'required',
            'pengirim' => 'required',
            'tertuju' => 'required',
            'alamat' => 'required',
            'perihal' => 'required',
            'disposisi' => 'required',
            'nama_katagori' => 'required',
            'foto.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $fotoPaths = [];

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $fotoPaths[] = $file->store('surat_keluar', 'public');
            }
        }

        DB::table('surat_keluar')->where('id', $id)->update([
            'tanggal_keluar' => $validated['tanggal_keluar'],
            'nomor_surat'   => $validated['nomor_surat'],
            'pengirim'      => $validated['pengirim'],
            'tertuju'       => $validated['tertuju'],
            'alamat'        => $validated['alamat'],
            'perihal'       => $validated['perihal'],
            'disposisi'     => $validated['disposisi'],
            'katagori' => $validated['nama_katagori'], // ✅ diperbaiki
            'foto' => count($fotoPaths) > 0 ? json_encode($fotoPaths)
            : DB::table('surat_keluar')->where('id', $id)->value('foto'),
        ]);

        return redirect()->route('surat_keluar')
            ->with('success', 'Data berhasil diperbarui.');
    }
    public function validasi($id)
{
    DB::table('surat_keluar')
        ->where('id', $id)
        ->update(['status_validasi' => 'disetujui']);

    return back()->with('success', 'Surat disetujui');
}

public function tolak($id)
{
    DB::table('surat_keluar')
        ->where('id', $id)
        ->update(['status_validasi' => 'ditolak']);

    return back()->with('success', 'Surat ditolak');
}
public function validasiTU($id)
{
    DB::table('surat_keluar')
        ->where('id', $id)
        ->update([
            'status_validasi' => 'disetujui'
        ]);

    return redirect()->back()->with('success', 'Surat berhasil diverifikasi TU');
}

public function terimaKepala($id)
{
    DB::table('surat_keluar')
        ->where('id', $id)
        ->update(['status_validasi' => 'disetujui']);

    return back();
}

public function tolakKepala($id)
{
    DB::table('surat_keluar')
        ->where('id', $id)
        ->update(['status_validasi' => 'ditolak']);

    return back();
}
}
