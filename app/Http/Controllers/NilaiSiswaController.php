<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NilaiSiswaController extends Controller
{
    public function index()
    {
   $nilai = DB::table('nilai_siswa')
    ->leftJoin('tbsiswa', 'nilai_siswa.nama_siswa', '=', 'tbsiswa.id')
    ->leftJoin('tbguru', 'nilai_siswa.wali_kelas', '=', 'tbguru.id')
    ->leftJoin('tbjenis', 'nilai_siswa.jenis_kelamin', '=', 'tbjenis.id')
    ->leftJoin('tbkelas', 'nilai_siswa.kelas_jurusan', '=', 'tbkelas.id')
    ->leftJoin('tbsemester', 'nilai_siswa.semester_ta', '=', 'tbsemester.id')
    ->select(
        'nilai_siswa.*',
        'tbsiswa.nama as nama_siswa',
        'tbguru.idguru as nama_wali_kelas',
        'tbjenis.idjenis as jenis_kelamin',
        'tbkelas.idkelas as kelas_jurusan',
        'tbsemester.idsemester as semester_ta'
    )
    ->get();


        $siswa = DB::table('tbsiswa')->get();
        $guru = DB::table('tbguru')->get();
        $jenis = DB::table('tbjenis')->get();
        $kelas = DB::table('tbkelas')->get();
        $semester = DB::table('tbsemester')->get();
        return view('nilai_siswa.list', [
            'judul' => 'DATA ARSIP NILAI SISWA',
            'nilai' => $nilai,
            'siswa' => $siswa,
            'guru' => $guru,
            'jenis'=>$jenis,
            'kelas'=>$kelas,
            'semester'=>$semester,

        ]);
    }

    public function create()
    {
        $siswa = DB::table('tbsiswa')->get();
        $guru = DB::table('tbguru')->get();
        $jenis = DB::table('tbjenis')->get();
        $kelas = DB::table('tbkelas')->get();
        $semester = DB::table('tbsemester')->get();


        return view('nilai_siswa.tambah', [
            'judul' => 'Form Arsip Nilai Siswa',
            'siswa' => $siswa,
            'guru' => $guru,
            'jenis'=>$jenis,
            'kelas'=>$kelas,
            'semester'=>$semester,

        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'idsiswa' => 'required|numeric',
            'idkelas' => 'required|numeric',
            'idsemester' => 'required|numeric',
            'idjenis' => 'required|numeric',
            'wali_kelas' => 'required|numeric',
            'foto.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

     $siswa = DB::table('tbsiswa')->where('id', $validated['idsiswa'])->first();
        if (!$siswa) {
            return back()->with('error', 'Siswa tidak ditemukan.');
        }
          $jenis = DB::table('tbjenis')->where('id', $validated['idjenis'])->first();
        if (!$jenis) {
            return back()->with('error', 'Siswa tidak ditemukan.');
        }
        $fotoPaths = [];
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $fotoPaths[] = $file->store('nilai_siswa', 'public');
            }
        }

        DB::table('nilai_siswa')->insert([
            'nama_siswa' => $validated['idsiswa'], // menyimpan id siswa
            'kelas_jurusan' => $validated['idkelas'],
            'semester_ta' => $validated['idsemester'],
            'jenis_kelamin' => $validated['idjenis'],
            'wali_kelas' => $validated['wali_kelas'], // menyimpan id guru
            'foto' => json_encode($fotoPaths),
        ]);

        return redirect()->route('nilai_siswa')->with('success', 'Data nilai siswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $nilai = DB::table('nilai_siswa')->where('id', $id)->first();
        $siswa = DB::table('tbsiswa')->get();
        $guru = DB::table('tbguru')->get();
        $jenis = DB::table('tbjenis')->get();
        $kelas = DB::table('tbkelas')->get();
        $semester = DB::table('tbsemester')->get();

         return view('nilai_siswa.formedit', compact('nilai', 'siswa', 'guru', 'jenis', 'kelas', 'semester'));
    }

  public function update(Request $request, $id)
{
    $validated = $request->validate([
        'nama_siswa'    => 'required|numeric',
        'kelas_jurusan' => 'required|numeric',
        'semester_ta'   => 'required|numeric',
        'jenis_kelamin' => 'required|numeric',
        'wali_kelas'    => 'required|numeric',
        'foto.*'        => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    // Ambil data lama
    $nilai = DB::table('nilai_siswa')->where('id', $id)->first();

    // Upload file baru jika ada
    if ($request->hasFile('foto')) {
        $fotoPaths = [];
        foreach ($request->file('foto') as $file) {
            $fotoPaths[] = $file->store('nilai_siswa', 'public');
        }
        $validated['foto'] = json_encode($fotoPaths);
    } else {
        // Tetap pakai file lama
        $validated['foto'] = $nilai->foto;
    }

    DB::table('nilai_siswa')->where('id', $id)->update([
        'nama_siswa'    => $validated['nama_siswa'],    // simpan ID siswa
        'kelas_jurusan' => $validated['kelas_jurusan'], // simpan ID kelas
        'semester_ta'   => $validated['semester_ta'],   // simpan ID semester
        'jenis_kelamin' => $validated['jenis_kelamin'], // simpan ID jenis
        'wali_kelas'    => $validated['wali_kelas'],    // simpan ID guru
        'foto'          => $validated['foto'],
    ]);

    return redirect()->route('nilai_siswa')
        ->with('success', 'Data nilai siswa berhasil diperbarui.');
}

    public function destroy($id)
    {
        DB::table('nilai_siswa')->where('id', $id)->delete();
        return redirect('admin/nilai_siswa')->with('success', 'Data nilai siswa berhasil dihapus.');
    }
    
}
