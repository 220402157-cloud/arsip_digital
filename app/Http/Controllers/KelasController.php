<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class kelascontroller extends Controller
{
    public function index(request $r){
        return view ('master_apps.kelas')
        ->with('judul','Data Kelas dan Jurusan')
        ;

}
public function create(request $r){
    return view ('master_apps.kelas')
        ->with('judul','Form Data Kelas dan Jurusan')
        ;
}
public function store(Request $request)
{
    // Validasi input dan file
    $validated = $request->validate([
        'idkelas' => 'required|string',
    ]);

    // Simpan ke database
    DB::table('tbkelas')->insert([
        'idkelas' => $validated['idkelas'],
    ]);

    return redirect('/tbkelas')->with('success', 'Data berhasil ditambahkan.');
}
    
public function destroy($id){
  DB::table('tbkelas')->where('id', $id)->delete();

  return view('master_apps.kelas')
  ->with('judul', 'DATA Kelas Dan Jurusan');

}
public function update(Request $request, $id)
{
    $validated = $request->validate([
        'idkelas' => 'required',

    ]);

    DB::table('tbkelas')->where('id', $id)->update([
        'idkelas' => $validated['idkelas'],

    ]);

    return redirect()->route('tbkelas', $id)->with('success', 'Data berhasil diperbarui.');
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

