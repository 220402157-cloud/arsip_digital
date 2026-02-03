@extends('index')
@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Form Input Data Arsip</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ url('arsip_guru/create') }}">Tambah</a></li>
                    <li class="breadcrumb-item active"><a href="{{ url('arsip_guru') }}">Kembali</a></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<form action="{{ route('arsip_guru.store') }}" method="post">
    @csrf
    <div class="card-body">
         <div class="form-group">
            <label for="nama_guru">Nama Guru</label>
            <input type="text" class="form-control" name="nama_guru" style="width: 40%;">
        </div>
         <div class="form-group">
            <label for="nip">NIP</label>
            <input type="text" class="form-control" name="nip" style="width: 40%;">
        </div>
         <div class="form-group">
            <label for="status_kepegawaian">Status Kepegawaian</label>
            <input type="text" class="form-control" name="status_kepegawaian" style="width: 40%;">
        </div>
        <div class="form-group">
            <label for="judul_arsip">Judul Arsip</label>
            <input type="text" class="form-control" name="judul_arsip" style="width: 40%;">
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
