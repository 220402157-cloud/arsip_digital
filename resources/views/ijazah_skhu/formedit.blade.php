@extends('index')
@section('content')
<div class="container mt-4">
    <h3>Edit Data Ijazah Dan SKHU</h3>
               @if(Auth::user()->type === 'admin')
               <form action="{{ route('ijazah_skhu.update', $ijazah->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
            <div class="card">
            <div class="card-body">
                <div class="form-group">
                    <label>Nama Siswa/i</label>
                    <select name="idsiswa" class="form-control" required>
                <option value="">- Pilih Siswa -</option>
                @foreach ($siswa as $s)
                    <option value="{{ $s->id}}" {{ old('idsiswa', $ijazah->idsiswa ?? '') == $s->id ? 'selected' : '' }}>
                        {{ $s->nama }}
                    </option>
                @endforeach
            </select>
                </div>
                <div class="form-group">
                    <label>Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control" value="{{ $ijazah->tempat_lahir }}" required>
                </div>
                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" value="{{ $ijazah->tanggal_lahir }}" required>
                </div>
                <div class="form-group">
                    <label>Nomor Peserta Ujian</label>
                    <input type="text" name="nopes_ujian" class="form-control" value="{{ $ijazah->nopes_ujian }}" required>
                </div>
                <div class="form-group">
                    <label>Nomor Ijazah</label>
                    <input type="text" name="nomor_ijazah" class="form-control" value="{{ $ijazah->nomor_ijazah }}" required>
                </div>
                <div class="form-group">
                    <label>Tahun Lulus</label>
                    <input type="text" name="tahun_lulus" class="form-control" value="{{ $ijazah->tahun_lulus }}" required>
                </div>
<div class="form-group">
    <label>File Ijazah (opsional)</label><br>
    @php
        $filesIjazah = json_decode($ijazah->foto_ijazah, true);
    @endphp
    @if(!empty($filesIjazah) && is_array($filesIjazah))
        <small class="d-block mb-2">File saat ini:</small>
        @foreach($filesIjazah as $file)
            <a href="{{ asset('storage/' . $file) }}" target="_blank" class="btn btn-sm btn-outline-primary mb-2">
                Lihat File
            </a>
        @endforeach
    @endif
    <input type="file" name="foto_ijazah[]" class="form-control mt-2" multiple>
    <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah file.</small>
</div>

<div class="form-group">
    <label>File SKHU (opsional)</label><br>
    @php
        $filesSkhu = json_decode($ijazah->foto_skhu, true);
    @endphp
    @if(!empty($filesSkhu) && is_array($filesSkhu))
        <small class="d-block mb-2">File saat ini:</small>
        @foreach($filesSkhu as $file)
            <a href="{{ asset('storage/' . $file) }}" target="_blank" class="btn btn-sm btn-outline-primary mb-2">
                Lihat File
            </a>
        @endforeach
    @endif
    <input type="file" name="foto_skhu[]" class="form-control mt-2" multiple>
    <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah file.</small>
</div>

                <div class="text-right mt-3">
                    <a href="{{ url('ijazah_skhu') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </form>
     @endif
</div>
@endsection
