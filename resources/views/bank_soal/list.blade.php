@extends('index')
@section('content')

<div class="container-fluid mt-3">
    <!-- Tombol Tambah -->
    @auth
        @if (Auth::user()->type === 'admin')
            <button class="btn btn-info mb-3" data-toggle="modal" data-target="#modal-default">
                Tambah Data
            </button>
        @endif
    @endauth

    <!-- Header Judul -->
    <div class="alert font-weight-bold text-white d-flex align-items-center mb-3" 
    style="background-color: #6f42c1;">
        <i class="fa fa-book mr-2"></i> ARSIP BANK SOAL
    </div>
</div>

    <!-- Tabel Data -->
    <div class="card">
        <div class="card-body">
              <table id="tabelBank" class="table table-bordered table-striped">
                <thead class="text-center bg-secondary text-white">
                    <tr>
                        <th>No</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelas dan Jurusan</th>
                        <th>Guru Pengampu</th>
                        <th>Kurikulum</th>
                        <th>Semester dan Tahun Ajaran</th>
                        <th>soal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @foreach(DB::table('bank_soal')->get() as $value)
                    <tr>
                        <td class="text-center">{{ $no++ }}</td>
                        <td>{{$value->mapel}}</td>
                        <td>{{$value->kelas_jurusan}}</td>
                        <td>{{ $value->guru_pengampu }}</td>
                        <td>{{ $value->kurikulum }}</td>
                        <td>{{ $value->semester_ta }}</td>
                        <td>{{ $value->soal }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <!-- Tombol LIHAT -->
                                @if($value->foto && count(json_decode($value->foto)) > 0)
                                <a href="#" data-toggle="modal" data-target="#lihatModal{{ $value->id }}"
                                    class="btn btn-info btn-sm d-flex align-items-center justify-content-center"
                                    style="width: 36px; height: 36px;" title="Lihat">
                                    <i class="fas fa-file-alt"></i>
                                </a>
                                @endif

                                <!-- Tombol UNDUH -->
                                @if($value->foto)
                                <a href="{{ asset('storage/' . json_decode($value->foto)[0]) }}"
                                    class="btn btn-success btn-sm d-flex align-items-center justify-content-center"
                                    style="width: 36px; height: 36px;" title="Unduh" download>
                                    <i class="fas fa-download"></i>
                                </a>
                                @endif

                                <!-- Tombol EDIT -->
                              @auth
                                @if(Auth::user()->type === 'admin')
                                    <a href="{{ route('bank_soal.edit', $value->id) }}"
                                    class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                    style="width: 36px; height: 36px;" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                @endif
                               @endauth

                                <!-- Tombol HAPUS -->
                                  @auth
                                @if(Auth::user()->type === 'admin')
                                <form method="POST" action="{{ route('bank_soal.delete', $value->id) }}"
                                    onsubmit="return confirm('Yakin hapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="btn btn-danger btn-sm d-flex align-items-center justify-content-center"
                                        style="width: 36px; height: 36px;" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                      @endif
                                @endauth
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL LIHAT SURAT -->
    @foreach(DB::table('bank_soal')->get() as $value)
    @if($value->foto && count(json_decode($value->foto)) > 0)
    <div class="modal fade" id="lihatModal{{ $value->id }}" tabindex="-1" role="dialog"
        aria-labelledby="lihatModalLabel{{ $value->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Lihat</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    @php
                        $file = json_decode($value->foto)[0];
                        $ext = pathinfo($file, PATHINFO_EXTENSION);
                    @endphp

                    @if(in_array($ext, ['jpg', 'jpeg', 'png']))
                        <img src="{{ asset('storage/' . $file) }}" class="img-fluid" style="max-height: 500px;">
                    @elseif($ext === 'pdf')
                        <embed src="{{ asset('storage/' . $file) }}" type="application/pdf" width="100%" height="500px" />
                    @else
                        <p class="text-muted">Format file tidak didukung: {{ $ext }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
    @endforeach

    <!-- Modal Tambah Data -->
    <div class="modal fade" id="modal-default">
        <div class="modal-dialog">
            <div class="modal-content">
                @if (Auth::user() && Auth::user()->type === 'admin')
                <form action="{{ route('bank_soal.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h4 class="modal-title">Form Tambah Bank Soal</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                    <!-- Form Input -->
                <div class="form-group">
                        <label>Mata Pelajaran</label>
                        <select name="idmapel" class="form-control" required>
                            <option value="">- Pilih Mapel -</option>
                            @foreach ($mapel ?? [] as $m)
                                <option value="{{ $m->id }}" {{ old('idmapel') == $m->idmapel ? 'selected' : '' }}>
                                     {{ $m->mapel ?? $m->nama_mapel ?? $m->idmapel }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                         <div class="form-group">
                        <label>Kelas dan Jurusan</label>
                        <select name="idkelas" class="form-control" required>
                            <option value="">- Pilih -</option>
                              @foreach ($kelas ?? [] as $k)
                                <option value="{{ $k->id }}" {{ old('idkelas') == $k->idkelas ? 'selected' : '' }}>
                                    {{ $k->kelas ?? $k->nama_kelas ?? $k->idkelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                        <div class="form-group">
                       <label>Guru Pengampu</label>
                      <select name="idguru" class="form-control" required>
                            <option value="">- Pilih Guru -</option>
                            @foreach ($guru ?? [] as $g)
                                <option value="{{ $g->id }}" {{ old('idguru') == $g->idguru ? 'selected' : '' }}>
                                {{ $g->guru ?? $g->nama_guru ?? $g->idguru }}
                                </option>
                            @endforeach
                        </select>
                          </div>

                        <div class="form-group">
                            <label>Kurikulum</label>
                            <input type="text" name="kurikulum" class="form-control">
                        </div>
                        <div class="form-group">
                       <label>Semester dan Tahun Ajaran</label>
                      <select name="idsemester" class="form-control" required>
                            <option value="">- Pilih -</option>
                            @foreach ($semester ?? [] as $s)
                                <option value="{{ $s->id }}" {{ old('idsemester') == $s->idsemester ? 'selected' : '' }}>
                                {{ $s->semester ?? $s->nama_semester ?? $s->idsemester }}
                                </option>
                            @endforeach
                        </select>
                          </div>
                        <div class="form-group">
                            <label>Soal</label>
                            <input type="text" name="soal" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Upload File</label>
                            <input type="file" name="foto[]" class="form-control" multiple>
                            @error('foto')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-info">Simpan</button>
                    </div>
                </form>
                 @endif
            </div>
        </div>
    </div>
</div>
@endsection
