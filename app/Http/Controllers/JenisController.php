<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class JenisController extends Controller
{
    public function index(request $r){
        return view ('master_apps.jenis')
        ->with('judul','DATA NAMA JENIS KELAMIN')
        ;

}
public function create(request $r){
    return view ('master_apps.jenis')
        ->with('judul','Form Data Jenis Kelamin')
        ;
}
public function store(Request $request)
{
    // Validasi input dan file
    $validated = $request->validate([
        'idjenis' => 'required|string',
    ]);

    // Simpan ke database
    DB::table('tbjenis')->insert([
        'idjenis' => $validated['jenis_kelamin'],
    ]);

    return redirect('/tbjenis')->with('success', 'Data berhasil ditambahkan.');
}
    
public function destroy($id){
  DB::table('tbjenis')->where('id', $id)->delete();

  return view('master_apps.jenis')
  ->with('judul', 'DATA NAMA JENIS KELAMIN');

}

public function update(Request $request, $id)
{
    $validated = $request->validate([
        'idjenis' => 'required',

    ]);

    DB::table('tbjenis')->where('id', $id)->update([
        'idjenis' => $validated['idjenis'],

    ]);

    return redirect()->route('tbjenis', $id)->with('success', 'Data berhasil diperbarui.');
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

