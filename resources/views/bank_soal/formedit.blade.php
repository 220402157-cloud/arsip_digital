@extends('index')

@section('content')
<div class="container mt-4">
    <h3>Edit Data Bank Soal</h3>

    @if(Auth::user()->type === 'admin')
    <form action="{{ route('bank_soal.update', $bank->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-body">

                <div class="form-group">
                    <label for="mapel">Mata Pelajaran</label>
                    <select name="mapel" class="form-control" required>
                        <option value="">- Pilih Mapel -</option>
                        @foreach ($mapel ?? [] as $m)
                            <option value="{{ $m->id }}" {{ old('idmapel', $bank->mapel ?? '') == $m->idmapel ? 'selected' : '' }}>
                                {{ $m->idmapel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Kelas dan Jurusan</label>
                    <select name="kelas_jurusan" class="form-control" required>
                        <option value="">- Pilih -</option>
                        @foreach ($kelas ?? [] as $k)
                            <option value="{{ $k->id }}" {{ old('idkelas', $bank->kelas_jurusan ?? '') == $k->idkelas ? 'selected' : '' }}>
                                {{ $k->idkelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="guru_pengampu">Guru Pengampu</label>
                    <select name="guru_pengampu" class="form-control" required>
                        <option value="">- Pilih Guru -</option>
                        @foreach ($guru ?? [] as $g)
                            <option value="{{ $g->id }}" {{ old('idguru', $bank->guru_pengampu ?? '') == $g->idguru ? 'selected' : '' }}>
                                {{ $g->idguru }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="kurikulum">Kurikulum</label>
                    <input type="text" name="kurikulum" class="form-control" value="{{ $bank->kurikulum }}" required>
                </div>

                <div class="form-group">
                    <label>Semester dan Tahun Ajaran</label>
                    <select name="semester_ta" class="form-control" required>
                        <option value="">- Pilih -</option>
                        @foreach ($semester ?? [] as $s)
                            <option value="{{ $s->id }}" {{ old('idsemester', $bank->semester_ta ?? '') == $s->idsemester ? 'selected' : '' }}>
                                {{ $s->idsemester }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="soal">Soal</label>
                    <input type="text" name="soal" class="form-control" value="{{ $bank->soal }}" required>
                </div>

                <div class="form-group">
                    <label>File (opsional)</label><br>
                    @if($bank->foto)
                        <small class="d-block mb-2">File saat ini:</small>
                        @foreach (json_decode($bank->foto ?? '[]') as $file)
                            <a href="{{ asset('storage/' . $file) }}" target="_blank" class="btn btn-sm btn-outline-primary mb-2">Lihat File</a>
                        @endforeach
                    @endif
                    <input type="file" name="foto[]" class="form-control mt-2" multiple>
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah file.</small>
                </div>

                <div class="text-right mt-3">
                    <a href="{{ url('bank_soal') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                </div>

            </div>
        </div>
    </form>
    @endif
</div>
@endsection
