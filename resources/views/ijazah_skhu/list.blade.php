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

    <!-- Header Arsip Ijazah & SKHU -->
   <div class="alert font-weight-bold text-white d-flex align-items-center mb-3" 
         style="background-color: #17a2b8; margin-bottom: 0;">
        <i class="fa fa-graduation-cap mr-2"></i>
        <span>ARSIP IJAZAH & SKHU</span>
    </div>

    <!-- Tabel Data -->
    <div class="card">
        <div class="card-body">
             <table id="tabelIjazah" class="table table-bordered table-striped">
                <thead class="text-center bg-secondary text-white">
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa/I</th>
                        <th>Tempat Lahir</th>
                        <th>Tanggal Lahir</th>
                        <th>Nomor Peserta Ujian</th>
                        <th>Nomor Ijazah</th>
                        <th>Tahun Lulus</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
@foreach($data
    as $value
)

                    <tr>
                        <td class="text-center">{{ $no++ }}</td>
                        <td>{{$value->namasiswa}}</td>
                        <td>{{$value->tempat_lahir}}</td>
                        <td>{{ $value->tanggal_lahir }}</td>
                        <td>{{ $value->nopes_ujian }}</td>
                        <td>{{ $value->nomor_ijazah }}</td>
                        <td>{{ $value->tahun_lulus }}</td>
                        <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                @php $ijazahFiles = json_decode($value->foto_ijazah, true); $ijazahFile = $ijazahFiles[0] ?? null; @endphp
                                @if($ijazahFile)
                                    <a href="#" data-toggle="modal" data-target="#lihatIjazahModal{{ $value->id }}" 
                                    class="btn btn-primary btn-sm d-flex align-items-center justify-content-center"
                                    style="width: 60px; height: 38px;" title="lihat" lihat>
                                       <i class="fas fa-file-alt" style="margin-right: 5px;"></i> Ijazah
                                    </a>
                                    <a href="{{ asset('storage/' . $ijazahFile) }}" download
                                     class="btn btn-success btn-sm d-flex align-items-center justify-content-center"
                                    style="width: 36px; height: 36px;" title="Unduh" download>
                                    <i class="fas fa-download"></i>
                                    </a>
                                @endif
                                @php $skhuFiles = json_decode($value->foto_skhu, true); $skhuFile = $skhuFiles[0] ?? null; @endphp
                                @if($skhuFile)
                                    <a href="#" data-toggle="modal" data-target="#lihatSkhuModal{{ $value->id }}"  
                                    class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                    style="width: 60px; height: 38px;" title="lihat" lihat>
                                       <i class="fas fa-file-alt" style="margin-right: 5px;"></i> SKHU                                 
                                    </a>
                                    <a href="{{ asset('storage/' . $skhuFile) }}" download  
                                    class="btn btn-success btn-sm d-flex align-items-center justify-content-center"
                                    style="width: 36px; height: 36px;" title="Unduh" download>
                                    <i class="fas fa-download"></i>
    
                                    </a>
                                @endif

                                @auth
                                @if(Auth::user()->type === 'admin')
                                    <a href="{{ route('ijazah_skhu.edit', $value->id) }}"
                                    class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                    style="width: 36px; height: 36px;" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                @endif
                               @endauth

                                @auth
                                @if(Auth::user()->type === 'admin')
                                <form method="POST" action="{{ route('ijazah_skhu.delete', $value->id) }}"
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
</div>

@foreach($data as $value)
    @php $ijazahFiles = json_decode($value->foto_ijazah, true); $ijazahFile = $ijazahFiles[0] ?? null; @endphp
    @if($ijazahFile)
    <div class="modal fade" id="lihatIjazahModal{{ $value->id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Lihat Ijazah</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body text-center">
                    <embed src="{{ asset('storage/' . $ijazahFile) }}" type="application/pdf" width="100%" height="500px" />
                </div>
            </div>
        </div>
    </div>
    @endif
    @php $skhuFiles = json_decode($value->foto_skhu, true); $skhuFile = $skhuFiles[0] ?? null; @endphp
    @if($skhuFile)
    <div class="modal fade" id="lihatSkhuModal{{ $value->id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Lihat SKHU</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body text-center">
                    <embed src="{{ asset('storage/' . $skhuFile) }}" type="application/pdf" width="100%" height="500px" />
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
                <form action="{{ route('ijazah_skhu.store') }}" method="POST" enctype="multipart/form-data">
           @csrf
            <div class="modal-header">
                        <h4 class="modal-title">Form Tambah Surat Masuk</h4>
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
                            <option value="{{ $s->id }}" {{ old('nama') == $s->nama ? 'selected' : '' }}>
                                {{ $s->nama }}
                            </option>
                        @endforeach
                    </select>
            </div>
    <div class="form-group">
        <label>Tempat Lahir</label>
        <input type="text" name="tempat_lahir" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Nomor Peserta Ujian</label>
        <input type="text" name="nopes_ujian" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Nomor Ijazah</label>
        <input type="text" name="nomor_ijazah" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Tahun Lulus</label>
        <input type="text" name="tahun_lulus" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Upload File Ijazah</label>
        <input type="file" name="foto_ijazah" class="form-control">
    </div>
    <div class="form-group">
        <label>Upload File SKHU</label>
        <input type="file" name="foto_skhu" class="form-control">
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
@endsection
