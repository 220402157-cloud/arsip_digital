@extends('index')

@section('content')
<div class="container">
    @if (session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @elseif (session('error'))
        <div class="alert alert-danger mt-2">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm mt-4" style="border: none; border-radius: 10px;">
        <div class="card-header bg-primary text-white" style="font-weight: bold;">
            <i class="fa fa-database"></i> Backup & Restore Database
        </div>
        <div class="card-body text-center">
            <p class="mb-4">Klik tombol di bawah ini untuk melakukan backup database atau mengunduh backup terbaru.</p>
           
            <a href="{{ route('arsip.download') }}" class="btn btn-success">
                <i class="fa fa-download"></i> Download Backup Terbaru
            </a>
        </div>
    </div>
</div>
@endsection
