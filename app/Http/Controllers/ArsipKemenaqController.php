<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class ArsipKemenaqController extends Controller
{
    public function index(request $r){
        return view ('arsip_kemenaq.list')
        ->with('judul','DATA ARSIP')
        ;

}
public function create(request $r){
    return view ('arsip_kemenaq.tambah')
        ->with('judul','Form Arsip')
        ;
}
public function store(Request $request)
{
    // Validasi input dan file
    $validated = $request->validate([
        'judul_arsip' => 'required|string',
        'kategori' => 'required|string',
        'tanggal_upload' => 'required|date',
        'foto.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    $fotoPaths = [];

    // Simpan file ke storage/public/surat_masuk
    if ($request->hasFile('foto')) {
        foreach ($request->file('foto') as $file) {
            if ($file->isValid()) {
                $fotoPaths[] = $file->store('arsip_kemenaq', 'public');
            }
        }
    }

    // Simpan ke database
    DB::table('arsip_kemenaq')->insert([
        'judul_arsip' => $validated['judul_arsip'],
        'kategori'   => $validated['kategori'],
        'tanggal_upload'   => $validated['tanggal_upload'],
        'foto'          => json_encode($fotoPaths), // Simpan path sebagai JSON
    ]);

    return redirect()->route('arsip_kemenaq')->with('success', 'Data Arsip berhasil ditambahkan.');
}
    
public function destroy($id){
  DB::table('arsip_kemenaq')->where('id', $id)->delete();

  return view('arsip_kemenaq.list')
  ->with('judul', 'DATA ARSIP');

}

public function edit($id)
{
    $arsip = DB::table('arsip_kemenaq')->where('id', $id)->first();
    return view('arsip_kemenaq.formedit', compact('arsip'));
}

public function update(Request $request, $id)
{
    $validated = $request->validate([
        'judul_arsip' => 'required',
        'kategori' => 'required',
        'tanggal_upload' => 'required|date',
        'foto.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    // File upload jika ada
    $fotoPaths = [];
    if ($request->hasFile('foto')) {
        foreach ($request->file('foto') as $file) {
            $fotoPaths[] = $file->store('arsip_kemenaq', 'public');
        }
    }

    DB::table('arsip_kemenaq')->where('id', $id)->update([
        'judul_arsip' => $validated['judul_arsip'],
        'kategori'   => $validated['kategori'],
        'tanggal_upload'       => $validated['tanggal_upload'],
        'foto' => count($fotoPaths) > 0 ? json_encode($fotoPaths) : DB::table('arsip_kemenaq')->where('id', $id)->value('foto'),


    ]);

    return redirect()->route('arsip_kemenaq', $id)->with('success', 'Data berhasil diperbarui.');
}

public function someOtherMethod()
{
    $id = 123; // Contoh nilai $id
    return $this->single($id);
}
public function single()
{
    return view ('single');
}
}

