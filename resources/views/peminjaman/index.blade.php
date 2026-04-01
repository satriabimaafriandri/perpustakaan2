@extends('layouts.master')

@section('content')
<div class="row">
    <div class="col-md-5">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white"><h5>Pinjam Buku Baru</h5></div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead><tr><th>Judul</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach($buku as $b)
                        <tr>
                            <td>{{ $b->Judul }}</td>
                            <td>
                                <form action="{{ route('peminjaman.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="BukuID" value="{{ $b->BukuID }}">
                                    <button class="btn btn-primary btn-sm">Pinjam</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white"><h5>Riwayat Pinjaman Saya</h5></div>
            <div class="card-body">
                @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
                <table class="table">
                    <thead><tr><th>Buku</th><th>Tgl Pinjam</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach($pinjamanSaya as $p)
                        <tr>
                            <td>{{ $p->buku->Judul }}</td>
                            <td>{{ $p->TanggalPeminjaman }}</td>
                            <td><span class="badge bg-secondary">{{ $p->StatusPeminjaman }}</span></td>
                            <td>
                                @if($p->StatusPeminjaman == 'Dipinjam')
                                <a href="{{ route('peminjaman.kembalikan', $p->PeminjamanID) }}" class="btn btn-success btn-sm">Kembalikan</a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection