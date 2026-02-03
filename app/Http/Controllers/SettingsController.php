<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    public function index(request $r){
        return view ('master_apps.settings')
        ->with('judul','DATA NAMA SISWA')
        ;

}
public function create(request $r){
    return view ('master_apps.Settings')
        ->with('judul','Form Data Nama Siswa')
        ;
}
public function store(Request $request)
{
    // Validasi input dan file
    $validated = $request->validate([
        'idsiswa' => 'required|string',
    ]);

    // Simpan ke database
    DB::table('tbsiswa')->insert([
        'idsiswa' => $validated['idsiswa'],
    ]);

    return redirect()->route('tbsiswa.index')->with('success', 'Data berhasil ditambahkan.');
}
    
public function destroy($id){
  DB::table('tbsiswa')->where('id', $id)->delete();

  return view('master_apps.settings')
  ->with('judul', 'DATA NAMA SISWA');

}

public function update(Request $request, $id)
{
    $validated = $request->validate([
        'idsiswa' => 'required',

    ]);

    DB::table('tbsiswa')->where('id', $id)->update([
        'idsiswa' => $validated['idsiswa'],

    ]);

    return redirect()->route('tbsiswa.index')->with('success', 'Data berhasil ditambahkan.');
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

