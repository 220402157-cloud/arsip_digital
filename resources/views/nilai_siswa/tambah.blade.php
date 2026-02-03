@extends('index')
@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Form Input Data/h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ url('nilai_siswa/create') }}">Tambah</a></li>
                    <li class="breadcrumb-item active"><a href="{{ url('nilai_siswa') }}">Kembali</a></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<form action="{{ route('nilai_siswa.store') }}" method="post">
    @csrf
    <div class="card-body">
          <div class="form-group">
            <label for="nama_siswa">Nama Siswa/i</label>
            <input type="text" class="form-control" name="nama_siswa" style="width: 40%;">
        </div>
        <div class="form-group">
            <label for="kelas">Kelas</label>
            <input type="text" class="form-control" name="kelas" style="width: 40%;">
        </div>
        <div class="form-group">
            <label for="jurusan">Jurusan</label>
            <input type="date" class="form-control" name="jurusan" style="width: 40%;">
        </div>
        <div class="form-group">
            <label for="semester">Semester</label>
            <input type="text" class="form-control" name="semester" style="width: 40%;">
        </div>
        <div class="form-group">
            <label for="tahun_ajaran">Tahun Ajaran</label>
            <input type="text" class="form-control" name="tahun_ajaran" style="width: 40%;">
        </div>
        <div class="form-group">
            <label for="jenis_kelamin">Jenis Kelamin</label>
            <input type="text" class="form-control" name="jenis_kelamin" style="width: 40%;">
        </div>
          <div class="form-group">
            <label for="wali_kelas">Wali Kelas</label>
            <input type="text" class="form-control" name="wali_kelas" style="width: 40%;">
        </div>
         <div class="form-group">
            <label>Upload File (jpg/png/pdf)</label>
            <input type="file" name="foto[]" class="form-control" multiple>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </div>
</form>
@endsection
