<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class SemesterController extends Controller
{
    public function index(request $r){
        return view ('master_apps.semester')
        ->with('judul','DATA NAMA SEMESTER & TAHUN AJARAN ')
        ;

}
public function create(request $r){
    return view ('master_apps.semester')
        ->with('judul','Form Data Semester & Tahun Ajaran')
        ;
}
public function store(Request $request)
{
    // Validasi input dan file
    $validated = $request->validate([
        'idsemester' => 'required|string',
    ]);

    // Simpan ke database
    DB::table('tbsemester')->insert([
        'idsemester' => $validated['idsemester'],
    ]);

    return redirect('/tbsemester')->with('success', 'Data berhasil ditambahkan.');
}
    
public function destroy($id){
  DB::table('tbsemester')->where('id', $id)->delete();

  return view('master_apps.semester')
  ->with('judul', 'DATA NAMA SEMESTER & TAHUN AJARAN');

}

public function update(Request $request, $id)
{
    $validated = $request->validate([
        'idsemester' => 'required',

    ]);

    DB::table('tbsemester')->where('id', $id)->update([
        'idsemester' => $validated['idsemester'],

    ]);

    return redirect()->route('tbsemester', $id)->with('success', 'Data berhasil diperbarui.');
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

