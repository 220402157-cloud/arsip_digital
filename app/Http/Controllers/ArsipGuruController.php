<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArsipguruController extends Controller
{
    public function index(Request $r)
    {
        $data = DB::table('arsip_guru')
            ->join('tbguru', 'arsip_guru.nama_guru', '=', 'tbguru.idguru')
            ->select('arsip_guru.*', 'tbguru.idguru as nama_guru')
            ->join('tbjenis', 'arsip_guru.jenis_kelamin', '=', 'tbjenis.idjenis')
            ->select('arsip_guru.*', 'tbjenis.idjenis as jenis_kelamin')
            ->get();

        $guru = DB::table('tbguru')->get();
        $jenis = DB::table('tbjenis')->get();

        return view('arsip_guru.list', [
            'judul' => 'DATA ARSIP GURU',
            'data' => $data,
            'guru' => $guru, 
            'jenis' => $jenis,  
        ]);
    }

    public function create()
    {
        $guru = DB::table('tbguru')->get();
        $jenis = DB::table('tbjenis')->get();

        return view('arsip_guru.tambah', [
            'judul' => 'Form Arsip Guru',
            'guru' => $guru,
            'jenis' => $jenis, 
         
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'idguru' => 'required|string',
            'idjenis' => 'required|string',
            'nip' => 'required|string',
            'status_kepegawaian' => 'required|string',
            'judul_arsip' => 'required|string',
            'foto.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $fotoPaths = [];

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                if ($file->isValid()) {
                    $fotoPaths[] = $file->store('arsip_guru', 'public');
                }
            }
        }

        DB::table('arsip_guru')->insert([
            'nama_guru' => $validated['idguru'],
            'jenis_kelamin' => $validated['idjenis'],
            'nip' => $validated['nip'],
            'status_kepegawaian' => $validated['status_kepegawaian'],
            'judul_arsip' => $validated['judul_arsip'],
            'foto' => json_encode($fotoPaths),
        ]);

        return redirect()->route('arsip_guru')->with('success', 'Data Arsip berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        DB::table('arsip_guru')->where('id', $id)->delete();

        return redirect()->route('arsip_guru')->with('success', 'Data berhasil dihapus.');
    }

    public function edit($id)
    {
        $arsip = DB::table('arsip_guru')->where('id', $id)->first();
        $guru = DB::table('tbguru')->get();
        $jenis = DB::table('tbjenis')->get();

        return view('arsip_guru.formedit', compact('arsip', 'guru', 'jenis'));
    }

  public function update(Request $request, $id)
{
    $validated = $request->validate([
        'nama_guru' => 'required|exists:tbguru,idguru',
        'jenis_kelamin' => 'required',
        'nip' => 'required|string',
        'status_kepegawaian' => 'required|string',
        'judul_arsip' => 'required|string',
        'foto.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    // Ambil data lama
    $arsip = DB::table('arsip_guru')->where('id', $id)->first();

    // Upload file baru jika ada
    if ($request->hasFile('foto')) {
        $fotoPaths = [];

        foreach ($request->file('foto') as $file) {
            $fotoPaths[] = $file->store('arsip_guru', 'public');
        }

        $validated['foto'] = json_encode($fotoPaths);
    } else {
        // Jika tidak upload file, pakai file lama
        $validated['foto'] = $arsip->foto;
    }

    DB::table('arsip_guru')->where('id', $id)->update([
        'nama_guru' => $validated['nama_guru'],
        'jenis_kelamin' => $validated['jenis_kelamin'],
        'nip' => $validated['nip'],
        'status_kepegawaian' => $validated['status_kepegawaian'],
        'judul_arsip' => $validated['judul_arsip'],
        'foto' => $validated['foto'],
    ]);

    return redirect()->route('arsip_guru')
        ->with('success', 'Data arsip guru berhasil diperbarui.');
}

}
