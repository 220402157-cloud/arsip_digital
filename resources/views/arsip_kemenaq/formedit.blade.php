@extends('index')

@section('content')
<div class="container mt-4">
    <h3>Edit Data Bank Soal</h3>

     @if(Auth::user()->type === 'admin')
        <form action="{{ route('arsip_kemenaq.update', $arsip->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-body">

                <div class="form-group">
                    <label for="judul_arsip">Judul Arsip</label>
                    <input type="text" name="judul_arsip" class="form-control" value="{{ $arsip->judul_arsip }}" required>
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <input type="text" name="kategori" class="form-control" value="{{ $arsip->kategori }}" required>
                </div>

                <div class="form-group">
                    <label for="tanggal_upload">Tanggal Upload</label>
                    <input type="date" name="tanggal_upload" class="form-control" value="{{ $arsip->tanggal_upload }}" required>
                </div>

                <div class="form-group">
                    <label>File(opsional)</label><br>
                    @if($arsip->foto)
                        <small class="d-block mb-2">File saat ini:</small>
                        @foreach(json_decode($arsip->foto) as $file)
                            <a href="{{ asset('storage/' . $file) }}" target="_blank" class="btn btn-sm btn-outline-primary mb-2">
                                Lihat File
                            </a>
                        @endforeach
                    @endif
                    <input type="file" name="foto[]" class="form-control mt-2" multiple>
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah file.</small>
                </div>

                <div class="text-right mt-3">
                    <a href="{{ url('arsip_kemenaq') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                </div>

            </div>
        </div>
    </form>
     @endif
</div>
@endsection
