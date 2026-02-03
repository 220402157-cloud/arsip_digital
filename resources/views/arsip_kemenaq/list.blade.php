@extends('index')
@section('content')

<div class="container-fluid mt-3">
    <!-- Tombol Tambah -->
    @auth
        @if (Auth::user()->type === 'admin')
            <button class="btn btn-info mb-2" data-toggle="modal" data-target="#modal-default">
                Tambah Data
            </button>
        @endif
    @endauth

    <!-- Header Arsip Kemenag -->
    <div class="alert text-white font-weight-bold d-flex align-items-center" style="background-color: #fd7e14;">
        <i class="fa fa-archive mr-2"></i> ARSIP KEMENAG
    </div>
</div>


    <!-- Tabel Data -->
    <div class="card">
        <div class="card-body">
            <table id="surat_masuk" class="table table-bordered table-striped">
                <thead class="text-center bg-secondary text-white">
                    <tr>
                        <th>No</th>
                        <th>Judul Arsip</th>
                        <th>Kategori</th>
                        <th>Tanggal Upload</th>
                        <th colspan="2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @foreach(DB::table('arsip_kemenaq')->get() as $value)
                    <tr>
                        <td class="text-center">{{ $no++ }}</td>
                        <td>{{ $value->judul_arsip }}</td>
                        <td>{{ $value->kategori }}</td>
                        <td>{{ $value->tanggal_upload }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <!-- Tombol LIHAT -->
                                @if($value->foto && count(json_decode($value->foto)) > 0)
                                <a href="#" data-toggle="modal" data-target="#lihatModal{{ $value->id }}"
                                    class="btn btn-info btn-sm d-flex align-items-center justify-content-center"
                                    style="width: 36px; height: 36px;" title="Lihat">
                                    <i class="fas fa-eye"></i>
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
                                    <a href="{{ route('arsip_kemenaq.edit', $value->id) }}"
                                    class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                    style="width: 36px; height: 36px;" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                @endif
                            @endauth

                                <!-- Tombol HAPUS -->
                                <form method="POST" action="{{ route('arsip_kemenaq.delete', $value->id) }}"
                                    onsubmit="return confirm('Yakin hapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="btn btn-danger btn-sm d-flex align-items-center justify-content-center"
                                        style="width: 36px; height: 36px;" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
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
    @foreach(DB::table('arsip_kemenaq')->get() as $value)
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
                <form action="{{ route('arsip_kemenaq.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h4 class="modal-title">Form Tambah Arsip</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Form Input -->
                        <div class="form-group">
                            <label>Judul Arsip</label>
                            <input type="text" name="judul_arsip" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Kategori</label>
                            <input type="text" name="kategori" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Tanggal Upload</label>
                            <input type="date" name="tanggal_upload" class="form-control">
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
