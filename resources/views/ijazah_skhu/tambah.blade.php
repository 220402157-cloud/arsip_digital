@extends('index')
@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Form Input Ijazah Dan SKHU</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ url('ijazah_skhu/create') }}">Tambah</a></li>
                    <li class="breadcrumb-item active"><a href="{{ url('ijazah_skhu') }}">Kembali</a></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<form action="{{ route('ijazah_skhu.store') }}" method="post">
    @csrf
    <div class="card-body">
        <div class="form-group">
            <label for="nama">Nama Siswa/i</label>
            <input type="text" class="form-control" name="nama" style="width: 40%;">
        </div>
        <div class="form-group">
            <label for="tempat_lahir">Tempat Lahir</label>
            <input type="date" class="form-control" name="tempat_lahir" style="width: 40%;">
        </div>
        <div class="form-group">
            <label for="tanggal_lahir">Tanggal Lahir</label>
            <input type="date" class="form-control" name="tanggal_lahir" style="width: 40%;">
        </div>
        <div class="form-group">
            <label for="nopes_ujian">Nomor Peserta Ujian</label>
            <input type="text" class="form-control" name="nopes_ujian" style="width: 40%;">
        </div>
          <div class="form-group">
            <label for="nomor_ijazah">Tahun Lulus</label>
            <input type="text" class="form-control" name="nomor_ijazah" style="width: 40%;">
        </div>
           <div class="form-group">
            <label for="tahun_lulus">Tahun Lulus</label>
            <input type="text" class="form-control" name="tahun_lulus" style="width: 40%;">
        </div>
        <div class="form-group">
        <label>Upload File Ijazah (jpg/png/pdf)</label>
        <input type="file" name="foto_ijazah" class="form-control" multiple>
        </div>
       <div class="form-group">
        <label>Upload File SKHU (jpg/png/pdf)</label>
        <input type="file" name="foto_skhu" class="form-control" multiple>
       </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </div>
</form>
@endsection
