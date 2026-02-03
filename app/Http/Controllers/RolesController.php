<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class RolesController extends Controller
{
    public function index(request $r){
        return view ('master_apps.roles')
        ->with('judul','DATA NAMA GURU')
        ;

}
public function create(request $r){
    return view ('master_apps.roles')
        ->with('judul','Form Data Nama Guru')
        ;
}
public function store(Request $request)
{
    // Validasi input dan file
    $validated = $request->validate([
        'idguru' => 'required|string',
    ]);

    // Simpan ke database
    DB::table('tbguru')->insert([
        'idguru' => $validated['idguru'],
    ]);

    return redirect('/tbguru')->with('success', 'Data berhasil ditambahkan.');
}
    
public function destroy($id){
  DB::table('tbguru')->where('id', $id)->delete();

  return view('master_apps.roles')
  ->with('judul', 'DATA NAMA GURU');

}

public function update(Request $request, $id)
{
    $validated = $request->validate([
        'idguru' => 'required',

    ]);

    DB::table('tbguru')->where('id', $id)->update([
        'idguru' => $validated['idguru'],

    ]);

    return redirect()->route('tbguru', $id)->with('success', 'Data berhasil diperbarui.');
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

