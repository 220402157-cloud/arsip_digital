<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Dashboard</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('lte/plugins/fontawesome-free/css/all.min.css')}}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="{{asset('lte/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css')}}">
  <!-- iCheck -->
  <link rel="stylesheet" href="{{asset('lte/plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">
  <!-- JQVMap -->
  <link rel="stylesheet" href="{{asset('lte/plugins/jqvmap/jqvmap.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('lte/dist/css/adminlte.min.css')}}">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="{{asset('lte/plugins/overlayScrollbars/css/OverlayScrollbars.min.css')}}">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="{{asset('lte/plugins/daterangepicker/daterangepicker.css')}}">
  <!-- summernote -->
  <link rel="stylesheet" href="{{asset('lte/plugins/summernote/summernote-bs4.min.css')}}">

</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="https://exo-cbt.mamuhammadiyah.sch.id/storage/public/21_11_2023_070409-Logo%20MA%20Muhammadiyah.png.webp" alt="" height="60" width="60">
  </div>

      <div class="navbar-search-block">
        <form class="form-inline">
          <div class="input-group input-group-sm">
            <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
            <div class="input-group-append">
              <button class="btn btn-navbar" type="submit">
                <i class="fas fa-search"></i>
              </button>
              <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
        </form>
      </div>
    </li>
 <!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">

<!-- Brand Logo -->
<a href="{{ route('home') }}" class="brand-link d-flex flex-column align-items-center text-center py-2">
  <img src="https://exo-cbt.mamuhammadiyah.sch.id/storage/public/21_11_2023_070409-Logo%20MA%20Muhammadiyah.png.webp"
       alt="Logo"
       class="brand-image img-circle elevation-3 mb-2"
       style="opacity: .95; max-width: 500px; height: auto;">
  <span class="brand-text font-weight-bold"
        style="font-size: 12px; color: white; line-height: 1.3; text-align: center;">
    MADRASAH ALIYAH MUHAMMADIYAH
  </span>
</a>

  <!-- Sidebar -->
  <div class="sidebar">

    <!-- Sidebar user panel -->
    <div class="user-panel mt-4 pb-2 mb-3 d-flex flex-column align-items-start px-3">
      <div class="info">
        <span class="text-white font-weight-bold small">DOKUMEN ARSIP SEKOLAH</span>
      </div>
    </div>


      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
    <a href="{{ route('home') }}" class="nav-link">
        <i class="nav-icon fas fa-home"></i>
        <p>Beranda</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('surat_masuk') }}" class="nav-link">
        <i class="nav-icon fas fa-envelope-open-text"></i>
        <p>Arsip Surat Masuk</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('surat_keluar') }}" class="nav-link">
        <i class="nav-icon fas fa-paper-plane"></i>
        <p>Arsip Surat Keluar</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('ijazah_skhu') }}" class="nav-link">
        <i class="nav-icon fas fa-certificate"></i>
        <p>Arsip Ijazah & SKHU</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('nilai_siswa') }}" class="nav-link">
        <i class="nav-icon fas fa-user-graduate"></i>
        <p>Arsip Nilai Siswa</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('arsip_guru') }}" class="nav-link">
        <i class="nav-icon fas fa-chalkboard-teacher"></i>
        <p>Arsip Guru</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('bank_soal') }}" class="nav-link">
        <i class="nav-icon fas fa-archive"></i>
        <p>Arsip Bank Soal</p>
    </a>
</li>


@auth
@if(Auth::user()->type === 'admin')
<li class="nav-item has-treeview {{ request()->is('users*') || request()->is('roles*') || request()->is('settings*') ? 'menu-open' : '' }}">
    <a href="#" class="nav-link {{ request()->is('users*') || request()->is('roles*') || request()->is('settings*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-cogs"></i>
        <p>
            Master Apps
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('tbpelajaran.index') }}" class="nav-link {{ request()->is('users*') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Master Pelajaran</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('tbguru.index') }}" class="nav-link {{ request()->is('roles*') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Master Nama Guru</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('tbsiswa.index') }}" class="nav-link {{ request()->is('settings*') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Master Nama Siswa/i</p>
            </a>
        </li>
          <li class="nav-item">
            <a href="{{ route('tbjenis.index') }}" class="nav-link {{ request()->is('jenis*') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Master Jenis Kelamin</p>
            </a>
        </li>
           <li class="nav-item">
            <a href="{{ route('tbkelas.index') }}" class="nav-link {{ request()->is('kelas*') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Master Kelas dan Jurusan</p>
            </a>
        </li>
         <li class="nav-item">
            <a href="{{ route('tbsemester.index') }}" class="nav-link {{ request()->is('semester*') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Master Semester & TA</p>
            </a>
         </li>
         <li class="nav-item">
            <a href="{{ route('tbkatagori.index') }}" class="nav-link {{ request()->is('katagori*') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Master Katagori</p>
            </a>
        </li>
    </ul>
</li>


<li class="nav-item">
    <a href="{{ route('backup.index') }}" class="nav-link">
        <i class="nav-icon fas fa-database"></i>
        <p>Backup & Restore</p>
    </a>
</li>
@endif
@endauth
  </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>


      