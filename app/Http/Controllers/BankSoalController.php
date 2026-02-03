<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BankSoalController extends Controller
{
   public function index()
{
    $data = DB::table('bank_soal')
        ->join('tbpelajaran', 'bank_soal.mapel', '=', 'tbpelajaran.idmapel')
        ->join('tbguru', 'bank_soal.guru_pengampu', '=', 'tbguru.idguru')
        ->join('tbkelas', 'bank_soal.kelas_jurusan', '=', 'tbkelas.idkelas')
        ->join('tbsemester', 'bank_soal.semester_ta', '=', 'tbsemester.idsemester')
        ->select('bank_soal.*', 'tbpelajaran.idmapel as mapel', 'tbguru.idguru as guru_pengampu')
        ->get();

    $mapel = DB::table('tbpelajaran')->get();
    $guru = DB::table('tbguru')->get();
    $kelas = DB ::table('tbkelas')->get();
    $semester = DB ::table('tbsemester')->get();

    return view('bank_soal.list', [
        'judul' => 'DATA ARSIP BANK SOAL',
        'data' => $data,
        'mapel' => $mapel,   // ✅ Kirim mapel
        'guru' => $guru,     // ✅ Kirim guru
        'kelas' => $kelas,
        'semester' => $semester,

    ]);
}

    public function create()
    {
        $mapel = DB::table('tbpelajaran')->get();
        $guru = DB::table('tbguru')->get();
        $kelas = DB::table('tbkelas')->get();
        $semester = DB::table('tbsemester')->get();

        return view('bank_soal.tambah', [
            'judul' => 'Form Arsip Bank Soal',
            'mapel' => $mapel,
            'guru' => $guru,
            'kelas' => $kelas,
            'semester' => $semester,

        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'idmapel' => 'required',
            'idkelas' => 'required',
            'idguru' => 'required',
            'kurikulum' => 'required',
            'idsemester' => 'required',
            'soal' => 'required',
            'foto.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $fotoPaths = [];
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $fotoPaths[] = $file->store('bank_soal', 'public');
            }
        }

        DB::table('bank_soal')->insert([
            'mapel' => $validated['idmapel'],
            'kelas_jurusan' => $validated['idkelas'],
            'guru_pengampu' => $validated['idguru'],
            'kurikulum' => $validated['kurikulum'],
            'semester_ta' => $validated['idsemester'],
            'soal' => $validated['soal'],
            'foto' => json_encode($fotoPaths),
        ]);

        return redirect()->route('bank_soal')->with('success', 'Data Bank Soal berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $bank = DB::table('bank_soal')->where('id', $id)->first();
        $mapel = DB::table('tbpelajaran')->get();
        $guru = DB::table('tbguru')->get();
        $kelas = DB::table('tbkelas')->get();
        $semester = DB::table('tbsemester')->get();

        return view('bank_soal.formedit', compact('bank', 'mapel', 'guru', 'semester', 'kelas'));
    }

    public function update(Request $request, $id)
    {
                dd($request);

        $validated = $request->validate([
            'idmapel' => 'required',
            'idkelas' => 'required',
            'idguru' => 'required',
            'kurikulum' => 'required',
            'idsemester' => 'required',
            'soal' => 'required',
            'foto.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $fotoPaths = [];
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $fotoPaths[] = $file->store('bank_soal', 'public');
            }
        }

        DB::table('bank_soal')->where('id', $id)->update([
            'mapel' => $validated['idmapel'],
            'kelas_jurusan' => $validated['idkelas'],
            'guru_pengampu' => $validated['idguru'],
            'kurikulum' => $validated['kurikulum'],
            'semester_ta' => $validated['idsemester'],
            'soal' => $validated['soal'],
            'foto' => count($fotoPaths) > 0 ? json_encode($fotoPaths) : DB::table('bank_soal')->where('id', $id)->value('foto'),
        ]);

        return redirect()->route('bank_soal')->with('success', 'Data Bank Soal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        DB::table('bank_soal')->where('id', $id)->delete();

        return redirect('admin/bank_soal')->with('success', 'Data Bank Soal berhasil dihapus.');
    }
}
