<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManagerController extends Controller
{
    public function index()
    {
        // Menampilkan data
        return view('manager.index');
    }

    public function create()
    {
        // Menampilkan form tambah
        return view('manager.create');
    }

    public function store(Request $request)
    {
        // Proses simpan data
    }

    public function show($id)
    {
        // Menampilkan detail data
    }

    public function edit($id)
    {
        // Menampilkan form edit data
    }

    public function update(Request $request, $id)
    {
        // Proses update data
    }

    public function destroy($id)
    {
        // Hapus data
    }
}
