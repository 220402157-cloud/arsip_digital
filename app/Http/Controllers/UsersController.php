<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class UsersController extends Controller
{
    public function index(request $r){
        return view ('master_apps.users')
        ->with('judul','DATA MATA PELAJARAN')
        ;

}
public function create(request $r){
    return view ('master_apps.users')
        ->with('judul','Form Data Mata Pelajaran')
        ;
}
public function store(Request $request)
{
    // Validasi input dan file
    $validated = $request->validate([
        'idmapel' => 'required|string',
    ]);

    // Simpan ke database
    DB::table('tbpelajaran')->insert([
        'idmapel' => $validated['idmapel'],
    ]);

    return redirect('/tbpelajaran')->with('success', 'Data berhasil ditambahkan.');
}
    
public function destroy($id){
  DB::table('tbpelajaran')->where('id', $id)->delete();

  return view('master_apps.users')
  ->with('judul', 'DATA MATA PELAJARAN');

}

public function update(Request $request, $id)
{
    $validated = $request->validate([
        'idmapel' => 'required',

    ]);

    DB::table('tbpelajaran')->where('id', $id)->update([
        'idmapel' => $validated['idmapel'],

    ]);

    return redirect()->route('tpelajaran', $id)->with('success', 'Data berhasil diperbarui.');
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

