@extends('index')
@section('content')

<div class="container-fluid mt-3">
    <!-- Tombol Tambah -->
    @auth
        @if (Auth::user()->type === 'admin')
            <div class="mb-3">
                <button class="btn btn-info" data-toggle="modal" data-target="#modal-defaults">
                    Tambah Data
                </button>
            </div>
        @endif
    @endauth

    <!-- Header -->
    <div class="alert text-white font-weight-bold d-flex align-items-center"role="alert" 
         style="background-color: orange; gap: 10px;"><i class="fa fa-folder-open"></i> <span>ARSIP SURAT KELUAR</span>
    </div>
</div>

    <!-- Tabel Data -->
    <div class="card">
        <div class="card-body">
             <table id="tabelSurat" class="table table-bordered table-striped">
                <thead class="text-center bg-secondary text-white">
                    <tr>
                        <th>No</th>
                        <th>Tanggal Surat Keluar</th>
                        <th>Nomor Surat</th>
                        <th>Pengirim</th>
                        <th>Tertuju</th>
                        <th>Alamat</th>
                        <th>Perihal</th>
                        <th>Disposisi</th>
                        <th>Katagori</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
              <tbody>
    @php $no = 1; @endphp
    @foreach($data as $value) {{-- ✅ PAKAI DATA DARI CONTROLLER --}}
    <tr>
        <td class="text-center">{{ $no++ }}</td>
        <td>{{ $value->tanggal_keluar }}</td>
        <td>{{ $value->nomor_surat }}</td>
        <td>{{ $value->pengirim }}</td>
        <td>{{ $value->tertuju }}</td>
        <td>{{ $value->alamat }}</td>
        <td>{{ $value->perihal }}</td>
        <td>{{ $value->disposisi }}</td>
        <td>{{ $value->nama_katagori ?? $value->katagori }}</td>

           <td class="text-center">
          {{-- ADMIN: hanya lihat status --}}
                @if(Auth::user()->type === 'admin')
                    @if($value->status_validasi == 'menunggu')
                        <span class="badge badge-warning">Menunggu Validasi</span>
                    @elseif($value->status_validasi == 'disetujui')
                        <span class="badge badge-success">Sudah Disetujui Ketua TU</span>
                    @else
                        <span class="badge badge-danger">Ditolak</span>
                    @endif
                @endif
{{-- KETUA: tombol validasi --}}
@if(Auth::user()->type === 'ketua')

    @if($value->status_validasi === 'menunggu')
        <div class="d-flex justify-content-center gap-1">

            <form action="{{ route('ketua.surat_keluar.validasi', $value->id) }}"
                  method="POST"
                  style="display:inline-block;">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-success btn-sm">
                    Terima
                </button>
            </form>

            <form action="{{ route('ketua.surat_keluar.tolak', $value->id) }}"
                  method="POST"
                  style="display:inline-block;">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-danger btn-sm">
                    Tolak
                </button>
            </form>

        </div>

    @elseif($value->status_validasi === 'disetujui')
        <span class="badge badge-success">Disetujui</span>

    @else
        <span class="badge badge-danger">Ditolak</span>
    @endif

@endif
      
                    @if(Auth::user()->type === 'kepala')
                        {{-- SUDAH DIVERIFIKASI TU --}}
                        @if($value->status_validasi === 'disetujui')
                            <div class="d-flex flex-column align-items-center" style="gap:6px;">

                                <span class="badge badge-info status-box">
                                    Terverifikasi TU
                                </span>

                        {{-- DITOLAK TU --}}
                        @elseif($value->status_validasi === 'ditolak')
                            <span class="badge badge-danger status-box">
                                Ditolak TU
                            </span>

                        {{-- BELUM MASUK WAKA --}}
                        @else
                            <span class="badge badge-warning status-box">
                                Menunggu
                            </span>
                        @endif
                    @endif
                    </td>
        <td class="text-center">
            <div class="d-flex justify-content-center gap-1">

              {{-- LIHAT (HANYA USER) --}}
                    @auth
                    @if(
                        in_array(Auth::user()->type, ['kepala', 'ketua']) &&
                        $value->foto &&
                        count(json_decode($value->foto)) > 0
                    )
                        <a href="#" data-toggle="modal" data-target="#lihatModal{{ $value->id }}"
                        class="btn btn-info btn-sm d-flex align-items-center justify-content-center"
                        style="width:36px; height:36px;" title="Lihat">
                            <i class="fas fa-file-alt"></i>
                        </a>
                    @endif
                    @endauth

                {{-- UNDUH --}}
                @if($value->foto)
                <a href="{{ asset('storage/' . json_decode($value->foto)[0]) }}"
                   class="btn btn-success btn-sm d-flex align-items-center justify-content-center"
                   style="width:36px;height:36px;" download>
                    <i class="fas fa-download"></i>
                </a>
                @endif

                {{-- EDIT --}}
                @auth
                @if(Auth::user()->type === 'admin')
                <a href="{{ route('surat_keluar.edit', $value->id) }}"
                   class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                   style="width:36px;height:36px;">
                    <i class="fas fa-edit"></i>
                </a>
                @endif
                @endauth

                {{-- HAPUS --}}
                @auth
                @if(Auth::user()->type === 'admin')
                <form method="POST" action="{{ route('surat_keluar.delete', $value->id) }}"
                      onsubmit="return confirm('Yakin hapus?')" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="btn btn-danger btn-sm d-flex align-items-center justify-content-center"
                        style="width:36px;height:36px;">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
                @endif
                @endauth
            </div>
        </td>
    </tr>
    @endforeach
</tbody>

    <!-- MODAL LIHAT SURAT -->
    @foreach(DB::table('surat_keluar')->get() as $value)
    @if($value->foto && count(json_decode($value->foto)) > 0)
    <div class="modal fade" id="lihatModal{{ $value->id }}" tabindex="-1" role="dialog"
        aria-labelledby="lihatModalLabel{{ $value->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Lihat Surat</h5>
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
    <div class="modal fade" id="modal-defaults">
        <div class="modal-dialog">
            <div class="modal-content">
                @if (Auth::user() && Auth::user()->type === 'admin')
                <form action="{{ route('surat_keluar.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h4 class="modal-title">Form Tambah Surat Keluar</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Form Input -->
                        <div class="form-group">
                            <label>Tanggal Surat Keluar</label>
                            <input type="date" name="tanggal_keluar" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Nomor Surat</label>
                            <input type="text" name="nomor_surat" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Pengirim</label>
                            <input type="text" name="pengirim" class="form-control">
                        </div>
                         <div class="form-group">
                            <label>Tertuju</label>
                            <input type="text" name="tertuju" class="form-control">
                        </div>
                         <div class="form-group">
                            <label>Alamat</label>
                            <input type="text" name="alamat" class="form-control">
                        </div>
                         <div class="form-group">
                            <label>Perihal</label>
                            <input type="text" name="perihal" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Disposisi</label>
                            <input type="text" name="disposisi" class="form-control">
                        </div>
                         <div class="form-group">
                        <label>Katagori</label>
                        <select name="nama_katagori" class="form-control" required>
                        <option value="">- Pilih katagori -</option>
                        @foreach ($katagori as $k)
                            <option value="{{ $k->id }}" {{ old('nama_katagori') == $k->nama_katagori ? 'selected' : '' }}>
                                {{ $k->nama_katagori }}
                            </option>
                        @endforeach
                    </select>
                        </div>
                        <div class="form-group">
                            <label>Upload Foto Surat</label>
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

<script>
function printFile(url) {
    const win = window.open(url, '_blank');
    win.onload = function () {
        win.print();
    };
}
</script>
@endsection
