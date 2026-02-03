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
    style="background-color: #28a745;">
        <i class="fa fa-folder-open mr-2"></i> ARSIP NILAI SISWA
    </div>
</div>

    <!-- Tabel Data -->
    <div class="card">
        <div class="card-body">
             <table id="tabelNilai" class="table table-bordered table-striped">
                <thead class="text-center bg-secondary text-white">
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa/i</th>
                        <th>Kelas dan Jurusan</th>
                        <th>Semester dan Tahun Ajaran</th>
                        <th>Jenis Kelamin</th>
                        <th>Wali Kelas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @foreach($nilai as $value)
                    <tr>
                        <td class="text-center">{{ $no++ }}</td>
                        <td>{{$value->nama_siswa}}</td>
                        <td>{{$value->kelas_jurusan}}</td>
                        <td>{{ $value->semester_ta }}</td>
                        <td>{{ $value->jenis_kelamin }}</td>
                        <td>{{ $value->nama_wali_kelas }}</td>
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
                                    <a href="{{ route('nilai_siswa.edit', $value->id) }}"
                                    class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                    style="width: 36px; height: 36px;" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                @endif
                              @endauth


                                <!-- Tombol HAPUS -->
                                   @auth
                                @if(Auth::user()->type === 'admin')
                                <form method="POST" action="{{ route('nilai_siswa.delete', $value->id) }}"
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
    @foreach(DB::table('nilai_siswa')->get() as $value)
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
                <form action="{{ route('nilai_siswa.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h4 class="modal-title">Form Tambah Data</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Form Input -->
                      <div class="form-group">
                        <label>Nama Siswa/i</label>
                        <select name="idsiswa" class="form-control" required>
                        <option value="">- Pilih Siswa -</option>
                        @foreach ($siswa as $s)
                            <option value="{{ $s->id }}" {{ old('id') == $s->id ? 'selected' : '' }}>
                                {{ $s->nama }}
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
                            <label>Jenis Kelamin</label>
                            <select name="idjenis" class="form-control" required>
                                    <option value="">- Pilih Jenis Kelamin -</option>
                                     @foreach ($jenis ?? [] as $j)
                                        <option value="{{ $j->id }}" {{ old('idjenis') == $j->idjenis ? 'selected' : '' }}>
                                              {{ $j->jenis ?? $j->nama_jenis ?? $j->idjenis }}
                                        </option>
                                    @endforeach
                                </select>
                        </div>
                        <div class="form-group">
                       <label>Wali Kelas</label>
                      <select name="wali_kelas" class="form-control" required>
                            <option value="">- Pilih Guru -</option>
                            @foreach ($guru ?? [] as $g)
                                <option value="{{ $g->id }}" {{ old('wali_kelas') == $g->idguru ? 'selected' : '' }}>
                                {{ $g->guru ?? $g->nama_guru ?? $g->idguru }}
                                </option>
                            @endforeach
                        </select>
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
