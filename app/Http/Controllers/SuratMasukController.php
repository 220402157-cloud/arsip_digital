<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuratMasukController extends Controller
{
    public function index(Request $request)
    {
        $data = DB::table('surat_masuk')
            ->leftJoin('tbkatagori', 'surat_masuk.katagori', '=', 'tbkatagori.id')
            ->select(
                'surat_masuk.*',
                'tbkatagori.nama_katagori'
            )
            ->orderBy('surat_masuk.tanggal_masuk', 'desc') // ✅ DATA TERBARU DI ATAS
            ->get();

        $katagori = DB::table('tbkatagori')->get();

        return view('surat_masuk.list', [
            'judul' => 'DATA ARSIP SURAT MASUK',
            'data' => $data,
            'katagori' => $katagori,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_masuk' => 'required|date',
            'nomor_surat' => 'required|string',
            'perihal' => 'required|string',
            'pengirim' => 'required|string',
            'disposisi' => 'required|string',
            'nama_katagori' => 'required|numeric',
            'foto.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $fotoPaths = [];

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                if ($file->isValid()) {
                    $fotoPaths[] = $file->store('surat_masuk', 'public');
                }
            }
        }

        DB::table('surat_masuk')->insert([
            'tanggal_masuk' => $validated['tanggal_masuk'],
            'nomor_surat'   => $validated['nomor_surat'],
            'perihal'       => $validated['perihal'],
            'pengirim'      => $validated['pengirim'],
            'disposisi'     => $validated['disposisi'],
            'katagori'      => $validated['nama_katagori'], // ✅ disesuaikan
            'foto'          => json_encode($fotoPaths),
        ]);

        return redirect()->route('surat_masuk')
            ->with('success', 'Data surat masuk berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        DB::table('surat_masuk')->where('id', $id)->delete();

        return redirect()->route('surat_masuk')
            ->with('success', 'Data berhasil dihapus');
    }

    public function edit($id)
    {
        $surat = DB::table('surat_masuk')->where('id', $id)->first();
        $katagori = DB::table('tbkatagori')->get();

        return view('surat_masuk.formedit', compact('surat', 'katagori'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'tanggal_masuk' => 'required|date',
            'nomor_surat' => 'required',
            'perihal' => 'required',
            'pengirim' => 'required',
            'disposisi' => 'required',
            'nama_katagori' => 'required',
            'foto.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $fotoPaths = [];

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $fotoPaths[] = $file->store('surat_masuk', 'public');
            }
        }

        DB::table('surat_masuk')->where('id', $id)->update([
            'tanggal_masuk' => $validated['tanggal_masuk'],
            'nomor_surat' => $validated['nomor_surat'],
            'perihal' => $validated['perihal'],
            'pengirim' => $validated['pengirim'],
            'disposisi' => $validated['disposisi'],
            'katagori' => $validated['nama_katagori'], // ✅ diperbaiki
            'foto' => count($fotoPaths) > 0
                ? json_encode($fotoPaths)
                : DB::table('surat_masuk')->where('id', $id)->value('foto'),
        ]);

        return redirect()->route('surat_masuk')
            ->with('success', 'Data berhasil diperbarui');
    }
public function validasi($id)
{
    DB::table('surat_masuk')
        ->where('id', $id)
        ->update(['status_validasi' => 'disetujui']);

    return back()->with('success', 'Surat disetujui');
}

public function tolak($id)
{
    DB::table('surat_masuk')
        ->where('id', $id)
        ->update(['status_validasi' => 'ditolak']);

    return back()->with('success', 'Surat ditolak');
}
public function validasiTU($id)
{
    DB::table('surat_masuk')
        ->where('id', $id)
        ->update([
            'status_validasi' => 'disetujui'
        ]);

    return redirect()->back()->with('success', 'Surat berhasil diverifikasi TU');
}

public function terimaKepala($id)
{
    DB::table('surat_masuk')
        ->where('id', $id)
        ->update(['status_validasi' => 'disetujui']);

    return back();
}

public function tolakKepala($id)
{
    DB::table('surat_masuk')
        ->where('id', $id)
        ->update(['status_validasi' => 'ditolak']);

    return back();
}


}
