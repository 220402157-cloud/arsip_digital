@extends('index')

@section('content')
<div class="container mt-4">
    <h3>Edit Data Surat Keluar</h3>

     @if(Auth::user()->type === 'admin')
        <form action="{{ route('surat_keluar.update', $surat->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-body">

                <div class="form-group">
                    <label for="tanggal_keluar">Tanggal Surat Keluar</label>
                    <input type="date" name="tanggal_keluar" class="form-control" value="{{ $surat->tanggal_keluar }}" required>
                </div>

                <div class="form-group">
                    <label for="nomor_surat">Nomor Surat</label>
                    <input type="text" name="nomor_surat" class="form-control" value="{{ $surat->nomor_surat }}" required>
                </div>

                <div class="form-group">
                    <label for="pengirim">Pengirim</label>
                    <input type="text" name="pengirim" class="form-control" value="{{ $surat->pengirim }}" required>
                </div>

                <div class="form-group">
                    <label for="tertuju">Tertuju</label>
                    <input type="text" name="tertuju" class="form-control" value="{{ $surat->tertuju }}" required>
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <input type="text" name="alamat" class="form-control" value="{{ $surat->alamat }}" required>
                </div>
                 <div class="form-group">
                    <label for="perihal">Perihal</label>
                    <input type="text" name="perihal" class="form-control" value="{{ $surat->perihal }}" required>
                </div>
                <div class="form-group">
                    <label for="disposisi">Disposisi</label>
                    <input type="text" name="disposisi" class="form-control" value="{{ $surat->disposisi }}" required>
                </div>
                  <div class="form-group">
                    <label>Katagori</label>
                    <select name="nama_katagori" class="form-control" required>
                <option value="">- Pilih Katagori -</option>
                @foreach ($katagori as $k)
                    <option value="{{ $k->id}}" {{ old('katagori', $surat->katagori ?? '') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_katagori }}
                    </option>
                @endforeach
            </select>                                                                                                                                                                                                               
                </div>
                <div class="form-group">
                    <label>File Surat (opsional)</label><br>
                    @if($surat->foto)
                        <small class="d-block mb-2">File saat ini:</small>
                        @foreach(json_decode($surat->foto) as $file)
                            <a href="{{ asset('storage/' . $file) }}" target="_blank" class="btn btn-sm btn-outline-primary mb-2">
                                Lihat File
                            </a>
                        @endforeach
                    @endif
                    <input type="file" name="foto[]" class="form-control mt-2" multiple>
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah file.</small>
                </div>

                <div class="text-right mt-3">
                    <a href="{{ url('surat_keluar') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </form>
     @endif
</div>
@endsection
