<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->q;

        // Contoh pencarian dari berbagai arsip (modifikasi sesuai kebutuhan)
        $results = DB::table('surat_masuk')
            ->where('nomor_surat', 'like', "%{$keyword}%")
            ->orWhere('perihal', 'like', "%{$keyword}%")
            ->get();

        return view('search.result', [
            'judul' => 'Hasil Pencarian',
            'keyword' => $keyword,
            'results' => $results,
        ]);
    }
}
