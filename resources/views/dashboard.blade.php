@extends('layouts.master')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="p-5 mb-4 bg-light rounded-3 shadow-sm">
            <div class="container-fluid py-5">
                <h1 class="display-5 fw-bold">Selamat Datang, {{ Auth::user()->NamaLengkap }}!</h1>
                <p class="col-md-8 fs-4">Anda login sebagai <strong>{{ strtoupper(Auth::user()->role) }}</strong>. Gunakan menu di atas untuk mengelola data perpustakaan.</p>
                <hr class="my-4">
                <div class="row text-center">
                    <div class="col-md-4">
                        <div class="card bg-primary text-white p-3 border-0 shadow">
                            <h3>Data Buku</h3>
                            <p>Kelola semua koleksi buku</p>
                            <a href="{{ route('buku.index') }}" class="btn btn-light btn-sm">Buka Menu</a>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card bg-success text-white p-3 border-0 shadow">
                            <h3>Peminjaman</h3>
                            <p>Lihat riwayat pinjam buku</p>
                            @if(Auth::user()->role == 'peminjam')
                                <a href="{{ route('home') }}" class="btn btn-light btn-sm">Mulai Pinjam</a>
                            @else
                                <a href="{{ route('laporan.cetak') }}" class="btn btn-light btn-sm">Lihat Transaksi</a>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card bg-warning text-dark p-3 border-0 shadow">
                            <h3>Laporan</h3>
                            <p>Generate laporan PDF/Cetak</p>
                            @if(Auth::user()->role != 'peminjam')
                                <a href="{{ route('laporan.cetak') }}" target="_blank" class="btn btn-dark btn-sm">Buka Laporan</a>
                            @else
                                <button class="btn btn-dark btn-sm" disabled>Akses Terbatas</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection