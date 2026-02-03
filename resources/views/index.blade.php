@extends('layouts.app')

@include('layouts.navbar')
@include('layouts.left-sidebar')
@include('layouts.script')

@section('content')
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0 text-dark">Dashboard</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </div>
    </div>
  </div>
</div>

@php
  use Illuminate\Support\Facades\DB;

  // Hitung total arsip
  $jumlah_surat_masuk = DB::table('surat_masuk')->count();
  $jumlah_surat_keluar = DB::table('surat_keluar')->count();
  $jumlah_ijazah = DB::table('ijazah_skhu')->count();
  $jumlah_guru = DB::table('arsip_guru')->count();
  $jumlah_nilai_siswa = DB::table('nilai_siswa')->count();
  $jumlah_bank_soal = DB::table('bank_soal')->count();

  // Ambil 2 arsip terbaru dari masing-masing tabel
  $surat_masuk_terbaru = DB::table('surat_masuk')->orderBy('id', 'desc')->limit(2)->get();
  $surat_keluar_terbaru = DB::table('surat_keluar')->orderBy('id', 'desc')->limit(2)->get();
  $ijazah_terbaru = DB::table('ijazah_skhu')
    ->leftJoin('tbsiswa', 'ijazah_skhu.idsiswa', '=', 'tbsiswa.id')
    ->select(
        'ijazah_skhu.*',
        'tbsiswa.nama as nama_siswa'
    )
    ->orderBy('ijazah_skhu.id', 'desc')
    ->limit(2)
    ->get();
  $guru_terbaru = DB::table('arsip_guru')->orderBy('id', 'desc')->limit(2)->get();
  $nilai_siswa_terbaru = DB::table('nilai_siswa')
    ->leftJoin('tbsiswa', 'nilai_siswa.nama_siswa', '=', 'tbsiswa.id')
    ->leftJoin('tbkelas', 'nilai_siswa.kelas_jurusan', '=', 'tbkelas.id')
    ->select(
        'nilai_siswa.*',
        'tbsiswa.nama as nama_siswa',
        'tbkelas.idkelas as namakelas'
    )
    ->orderBy('nilai_siswa.id', 'desc')
    ->limit(2)
    ->get();

  $bank_soal_terbaru = DB::table('bank_soal')->orderBy('id', 'desc')->limit(2)->get();
  @endphp

<section class="content">
  <div class="container-fluid">

    <!-- Tabel Arsip Terbaru -->
    <div class="row mt-4">
      <!-- Surat Masuk -->
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header bg-primary text-white">
            <h3 class="card-title">📬 Surat Masuk Terbaru</h3>
          </div>
          <div class="card-body p-0">
            <table class="table table-bordered mb-0">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nomor Surat</th>
                  <th>Asal Surat</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($surat_masuk_terbaru as $index => $surat)
                  <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $surat->nomor_surat ?? '-' }}</td>
                    <td>{{ $surat->pengirim ?? '-' }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Surat Keluar -->
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header bg-info text-white">
            <h3 class="card-title">📤 Surat Keluar Terbaru</h3>
          </div>
          <div class="card-body p-0">
            <table class="table table-bordered mb-0">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nomor Surat</th>
                  <th>Tujuan Surat</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($surat_keluar_terbaru as $index => $surat)
                  <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $surat->nomor_surat ?? '-' }}</td>
                    <td>{{ $surat->tertuju ?? '-' }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Ijazah -->
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header bg-success text-white">
            <h3 class="card-title">🎓 Ijazah & SKHU Terbaru</h3>
          </div>
          <div class="card-body p-0">
            <table class="table table-bordered mb-0">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama Siswa</th>
                  <th>Tahun Lulus</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($ijazah_terbaru as $index => $ijazah)
                  <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $ijazah->nama_siswa ?? '-' }}</td>
                    <td>{{ $ijazah->tahun_lulus ?? '-' }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Nilai Siswa -->
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header bg-warning text-white">
            <h3 class="card-title">📘 Nilai Siswa Terbaru</h3>
          </div>
          <div class="card-body p-0">
            <table class="table table-bordered mb-0">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama Siswa/i</th>
                  <th>Kelas</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($nilai_siswa_terbaru as $index => $nilai)
                  <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $nilai->nama_siswa ?? '-' }}</td>
                    <td>{{ $nilai->namakelas ?? '-' }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Guru -->
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header bg-teal text-white">
            <h3 class="card-title">👩‍🏫 Arsip Guru Terbaru</h3>
          </div>
          <div class="card-body p-0">
            <table class="table table-bordered mb-0">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama Guru</th>
                  <th>NIP</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($guru_terbaru as $index => $guru)
                  <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $guru->nama_guru ?? '-' }}</td>
                    <td>{{ $guru->nip ?? '-' }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>

        <!-- Bank Soal -->
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header bg-primary text-white d-flex align-items-center">
            <h3 class="card-title mb-0 fw-semibold">📖 Bank Soal Terbaru</h3>
          </div>
          <div class="card-body p-0">
            <table class="table table-bordered mb-0">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Mata pelajaran</th>
                  <th>Kelas & Jurusan</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($bank_soal_terbaru as $index => $bank)
                  <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $bank->mapel ?? '-' }}</td>
                    <td>{{ $bank->kelas_jurusan ?? '-' }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
@endsection
