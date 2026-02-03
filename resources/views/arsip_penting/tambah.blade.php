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
                    <li class="breadcrumb-item"><a href="{{ url('arsip_penting/create') }}">Tambah</a></li>
                    <li class="breadcrumb-item active"><a href="{{ url('arsip_penting') }}">Kembali</a></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<form action="{{ route('arsip_penting.store') }}" method="post">
    @csrf
    <div class="card-body">
        <div class="form-group">
            <label for="judul_arsip">Judul Arsip</label>
            <input type="text" class="form-control" name="judul_arsip" style="width: 40%;">
        </div>
        <div class="form-group">
            <label for="kategori">Kategori</label>
            <input type="text" class="form-control" name="kategori" style="width: 40%;">
        </div>
        <div class="form-group">
            <label for="tanggal_upload">Tanggal Upload</label>
            <input type="text" class="form-control" name="tanggal_upload" style="width: 40%;">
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
