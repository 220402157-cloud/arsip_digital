@extends('index')

@section('content')
<div class="container mt-4">
    <h3>Edit Data Nilai Siswa</h3>

    @if(Auth::user()->type === 'admin')
    <form action="{{ route('nilai_siswa.update', $nilai->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-body">

                {{-- Nama Siswa --}}
                <div class="form-group">
                    <label>Nama Siswa/i</label>
                    <select name="nama_siswa" class="form-control" required>
                        <option value="">- Pilih -</option>
                        @foreach ($siswa as $s)
                            <option value="{{ $s->id }}"
                                {{ old('nama_siswa', $nilai->nama_siswa) == $s->id ? 'selected' : '' }}>
                                {{ $s->nama ?? $s->id }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Kelas & Jurusan --}}
                <div class="form-group">
                    <label>Kelas dan Jurusan</label>
                    <select name="kelas_jurusan" class="form-control" required>
                        <option value="">- Pilih -</option>
                        @foreach ($kelas as $k)
                            <option value="{{ $k->id }}"
                                {{ old('kelas_jurusan', $nilai->kelas_jurusan) == $k->idkelas ? 'selected' : '' }}>
                                {{ $k->nama_kelas ?? $k->idkelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Semester & TA --}}
                <div class="form-group">
                    <label>Semester dan Tahun Ajaran</label>
                    <select name="semester_ta" class="form-control" required>
                        <option value="">- Pilih -</option>
                        @foreach ($semester as $s)
                            <option value="{{ $s->id }}"
                                {{ old('semester_ta', $nilai->semester_ta) == $s->idsemester ? 'selected' : '' }}>
                                {{ $s->semester ?? $s->idsemester }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Jenis Kelamin --}}
                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-control" required>
                        <option value="">- Pilih Jenis Kelamin -</option>
                        @foreach ($jenis as $j)
                            <option value="{{ $j->id }}"
                                {{ old('jenis_kelamin', $nilai->jenis_kelamin) == $j->idjenis ? 'selected' : '' }}>
                                {{ $j->nama_jenis ?? $j->idjenis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Wali Kelas --}}
                <div class="form-group">
                    <label>Wali Kelas</label>
                    <select name="wali_kelas" class="form-control" required>
                        <option value="">- Pilih Guru -</option>
                        @foreach ($guru as $g)
                            <option value="{{ $g->id }}"
                                {{ old('wali_kelas', $nilai->wali_kelas) == $g->idguru ? 'selected' : '' }}>
                                {{ $g->nama_guru ?? $g->idguru }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- File --}}
                <div class="form-group">
                    <label>File (Opsional)</label><br>

                    @if($nilai->foto)
                        <small class="d-block mb-2">File saat ini:</small>
                        @foreach (json_decode($nilai->foto) as $file)
                            <a href="{{ asset('storage/' . $file) }}" target="_blank"
                               class="btn btn-sm btn-outline-primary mb-1">
                                Lihat File
                            </a>
                        @endforeach
                    @endif

                    <input type="file" name="foto[]" class="form-control mt-2" multiple>
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti file</small>
                </div>

                {{-- Tombol --}}
                <div class="text-right mt-3">
                    <a href="{{ route('nilai_siswa') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                </div>

            </div>
        </div>
    </form>
    @endif
</div>
@endsection
