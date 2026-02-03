@extends('index')
@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Form Input Surat Keluar</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ url('surat_keluar/create') }}">Tambah</a></li>
                    <li class="breadcrumb-item active"><a href="{{ url('surat_keluar') }}">Kembali</a></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<form action="{{ route('surat_keluar.store') }}" method="post">
    @csrf
    <div class="card-body">
        <div class="form-group">
            <label for="tanggal_masuk">Tanggal Surat Masuk</label>
            <input type="text" class="form-control" name="tanggal_masuk" style="width: 40%;">
        </div>
        <div class="form-group">
            <label for="no_surat">Nomor Surat</label>
            <input type="date" class="form-control" name="no_surat" style="width: 40%;">
        </div>
         <div class="form-group">
            <label for="pengirim">Pengirim</label>
            <input type="text" class="form-control" name="pengirim" style="width: 40%;">
        </div>
         <div class="form-group">
            <label for="tertuju">Tertuju</label>
            <input type="text" class="form-control" name="tertuju" style="width: 40%;">
        </div>
         <div class="form-group">
            <label for="alamat">Alamat</label>
            <input type="text" class="form-control" name="alamat" style="width: 40%;">
        </div>
        <div class="form-group">
            <label for="perihal">Perihal</label>
            <input type="text" class="form-control" name="perihal" style="width: 40%;">
        </div>
          <div class="form-group">
            <label for="disposisi">Disposisi</label>
            <input type="text" class="form-control" name="disposisi" style="width: 40%;">
        </div>
         <div class="form-group">
            <label for="isi_disposisi">Isi Disposisi</label>
            <input type="text" class="form-control" name="isi_disposisi" style="width: 40%;">
        </div>
         <div class="form-group">
            <label>Upload File Surat (jpg/png/pdf)</label>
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
