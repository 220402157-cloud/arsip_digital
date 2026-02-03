@extends('index')
@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Form Input Data Bank Soal</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ url('bank_soal/create') }}">Tambah</a></li>
                    <li class="breadcrumb-item active"><a href="{{ url('bank_soal') }}">Kembali</a></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<form action="{{ route('bank_soal.store') }}" method="post"  enctype="multipart/form-data">
    @csrf
    <div class="card-body">
        <div class="form-group">
            <label for="mapel">Mata Pelajaran</label>
            <input type="text" class="form-control" name="mapel" style="width: 40%;">
        </div>
        <div class="form-group">
            <label for="kelas_jurusan">Kelas dan Jurusan</label>
            <input type="text" class="form-control" name="kelas_jurusan" style="width: 40%;">
        </div>
        <div class="form-group">
            <label for="guru_pengampu">Guru Pengampu</label>
            <input type="text" class="form-control" name="guru_pengampu" style="width: 40%;">
        </div>
        <div class="form-group">
            <label for="kurikulum">Kurikulum</label>
            <input type="text" class="form-control" name="kurikulum" style="width: 40%;">
        </div>
          <div class="form-group">
            <label for="semester_ta">Semester dan Tahun Ajaran</label>
            <input type="text" class="form-control" name="semster_ta" style="width: 40%;">
        </div>
           <div class="form-group">
            <label for="soal">soal</label>
            <input type="text" class="form-control" name="soal" style="width: 40%;">
        </div>
         <div class="form-group">
            <label>Upload File (jpg/png/pdf)</label>
            <input type="file" name="foto" class="form-control" multiple>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </div>
</form>
@endsection
