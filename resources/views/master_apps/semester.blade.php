@extends('index')

@section('content')
<div class="main-content container-fluid">
    <h1>{{ $judul }}</h1>

    <!-- Tombol Tambah -->
    <div class="mb-3">
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-default">
            Tambah Data
        </button>
    </div>

    <!-- Tabel Data -->
    <div class="card">
        <div class="card-body">
            <table id="surat_masuk" class="table table-bordered table-striped">
                <thead class="text-center bg-secondary text-white">
                    <tr>
                        <th>No</th>
                        <th>Semester dan Tahun Ajaran</th>
                        <th colspan="2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @foreach(DB::table('tbsemester')->get() as $value)
                    <tr>
                        <td class="text-center">{{ $no++ }}</td>
                        <td>{{ $value->idsemester }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">


                                <!-- Tombol HAPUS -->
                                <form method="POST" action="{{ route('tbsemester.destroy', $value->id) }}"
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

    <!-- Modal Tambah Data -->
    <div class="modal fade" id="modal-default">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ url('/tbsemester') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h4 class="modal-title">Form Tambah Semester dan Tahun Ajaran</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Form Input -->
                          <div class="form-group">
                            <label>Semester dan Tahun Ajaran</label>
                            <input type="text" name="idsemester" class="form-control">
                        </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-info">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
