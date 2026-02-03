<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IjazahController extends Controller
{
    public function index()
    {
        $data = DB::table('ijazah_skhu')
            ->leftjoin('tbsiswa', 'ijazah_skhu.idsiswa', '=', 'tbsiswa.id')
            ->select('ijazah_skhu.*', 'tbsiswa.nama as namasiswa')
            ->get();
        $siswa = DB::table('tbsiswa')->get();

        return view('ijazah_skhu.list', [
            'judul' => 'DATA ARSIP FILE IJAZAH DAN SKHU',
            'data' => $data,
            'siswa' => $siswa,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'idsiswa' => 'required|numeric',
            'tempat_lahir' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'nopes_ujian' => 'required|string',
            'nomor_ijazah' => 'required|string',
            'tahun_lulus' => 'required|string',
            'foto_ijazah' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'foto_skhu' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $siswa = DB::table('tbsiswa')->where('id', $validated['idsiswa'])->first();
        if (!$siswa) {
            return back()->with('error', 'Siswa tidak ditemukan.');
        }

        $ijazahPath = $request->hasFile('foto_ijazah') ? $request->file('foto_ijazah')->store('ijazah', 'public') : null;
        $skhuPath = $request->hasFile('foto_skhu') ? $request->file('foto_skhu')->store('skhu', 'public') : null;

        DB::table('ijazah_skhu')->insert([
            'idsiswa' => $validated['idsiswa'],
            'tempat_lahir' => $validated['tempat_lahir'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'nopes_ujian' => $validated['nopes_ujian'],
            'nomor_ijazah' => $validated['nomor_ijazah'],
            'tahun_lulus' => $validated['tahun_lulus'],
            'foto_ijazah' => json_encode([$ijazahPath]),
            'foto_skhu' => json_encode([$skhuPath]),
        ]);

        return redirect()->route('ijazah_skhu')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $ijazah = DB::table('ijazah_skhu')->where('id', $id)->first();
        $siswa = DB::table('tbsiswa')->get();

        if (!$ijazah) {
            return redirect()->route('ijazah_skhu')->with('error', 'Data tidak ditemukan.');
        }

        return view('ijazah_skhu.formedit', compact('ijazah', 'siswa'));
    }

    public function update(Request $request, $id)
    {
     $validated = $request->validate([

            'idsiswa' => 'required|numeric',

    'tempat_lahir' => 'required|string',
    'tanggal_lahir' => 'required|date',
    'nopes_ujian' => 'required|string',
    'nomor_ijazah' => 'required|string',
    'tahun_lulus' => 'required|string',

]);


$existing = DB::table('ijazah_skhu')->where('id', $id)->first();
if (!$existing) {
    return redirect()->route('ijazah_skhu')->with('error', 'Data tidak ditemukan.');
}

// Simpan path file lama
$oldIjazah = $existing->foto_ijazah;
$oldSkhu = $existing->foto_skhu;

// Ganti file ijazah jika ada upload baru
if ($request->hasFile('foto_ijazah')) {
        $paths = [];
        foreach ($request->file('foto_ijazah') as $file) {
            $paths[] = $file->store('ijazah', 'public'); // simpan di storage/app/public/ijazah
        }
        $existing->foto_ijazah = json_encode($paths);
    }

    // === Upload multi-file SKHU ===
    if ($request->hasFile('foto_skhu')) {
        $paths = [];
        foreach ($request->file('foto_skhu') as $file) {
            $paths[] = $file->store('skhu', 'public');
        }
        $existing->foto_skhu = json_encode($paths);
    }

// Update data ke database
DB::table('ijazah_skhu')->where('id', $id)->update([
    'idsiswa' => $validated['idsiswa'],
    'tempat_lahir' => $validated['tempat_lahir'],
    'tanggal_lahir' => $validated['tanggal_lahir'],
    'nopes_ujian' => $validated['nopes_ujian'],
    'nomor_ijazah' => $validated['nomor_ijazah'],
    'tahun_lulus' => $validated['tahun_lulus'],
    'foto_ijazah' => $existing->foto_ijazah,
    'foto_skhu' => $existing->foto_skhu,
]);

return redirect()->route('ijazah_skhu')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $existing = DB::table('ijazah_skhu')->where('id', $id)->first();
        if (!$existing) {
            return redirect()->route('ijazah_skhu')->with('error', 'Data tidak ditemukan.');
        }

        DB::table('ijazah_skhu')->where('id', $id)->delete();

        return redirect()->route('ijazah_skhu')->with('success', 'Data berhasil dihapus.');
    }
}

