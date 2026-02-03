@extends('index')

@section('content')
<div class="container mt-4">
    <h3>Edit Data Arsip Guru</h3>

    @if(Auth::user()->type === 'admin')
    <form action="{{ route('arsip_guru.update', $arsip->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-body">

                {{-- Nama Guru --}}
                <div class="form-group">
                    <label>Nama Guru</label>
                    <select name="nama_guru" class="form-control" required>
                        <option value="">- Pilih Guru -</option>
                        @foreach ($guru as $g)
                            <option value="{{ $g->idguru }}"
                                {{ old('nama_guru', $arsip->nama_guru) == $g->idguru ? 'selected' : '' }}>
                                {{ $g->nama_guru ?? $g->idguru }}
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
                            <option value="{{ $j->idjenis }}"
                                {{ old('jenis_kelamin', $arsip->jenis_kelamin) == $j->idjenis ? 'selected' : '' }}>
                                {{ $j->nama_jenis ?? $j->idjenis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- NIP --}}
                <div class="form-group">
                    <label>NIP</label>
                    <input type="text" name="nip" class="form-control"
                        value="{{ old('nip', $arsip->nip) }}" required>
                </div>

                {{-- Status Kepegawaian --}}
                <div class="form-group">
                    <label>Status Kepegawaian</label>
                    <input type="text" name="status_kepegawaian" class="form-control"
                        value="{{ old('status_kepegawaian', $arsip->status_kepegawaian) }}" required>
                </div>

                {{-- Judul Arsip --}}
                <div class="form-group">
                    <label>Judul Arsip</label>
                    <input type="text" name="judul_arsip" class="form-control"
                        value="{{ old('judul_arsip', $arsip->judul_arsip) }}" required>
                </div>

                {{-- File --}}
                <div class="form-group">
                    <label>File (Opsional)</label><br>

                    @if($arsip->foto)
                        <small class="d-block mb-2">File saat ini:</small>
                        @foreach(json_decode($arsip->foto) as $file)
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
                    <a href="{{ route('arsip_guru') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                </div>

            </div>
        </div>
    </form>
    @endif
</div>
@endsection
