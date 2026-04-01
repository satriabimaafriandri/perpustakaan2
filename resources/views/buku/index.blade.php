@extends('layouts.master')

@section('content')
<div class="card shadow border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Buku</h5>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#tambahBuku">Tambah Buku</button>
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th width="200px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($buku as $b)
                <tr>
                    <td>{{ $b->Judul }}</td>
                    <td>{{ $b->Penulis }}</td>
                    <td>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#edit{{ $b->BukuID }}">
                            Edit
                        </button>

                        <form action="{{ route('buku.destroy', $b->BukuID) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@foreach($buku as $b)
<div class="modal fade" id="edit{{ $b->BukuID }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('buku.update', $b->BukuID) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Buku: {{ $b->Judul }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Judul</label>
                        <input type="text" name="Judul" value="{{ $b->Judul }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Penulis</label>
                        <input type="text" name="Penulis" value="{{ $b->Penulis }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Penerbit</label>
                        <input type="text" name="Penerbit" value="{{ $b->Penerbit }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Tahun Terbit</label>
                        <input type="number" name="TahunTerbit" value="{{ $b->TahunTerbit }}" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<div class="modal fade" id="tambahBuku" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('buku.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Buku Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" name="Judul" placeholder="Judul" class="form-control mb-2" required>
                <input type="text" name="Penulis" placeholder="Penulis" class="form-control mb-2" required>
                <input type="text" name="Penerbit" placeholder="Penerbit" class="form-control mb-2" required>
                <input type="number" name="TahunTerbit" placeholder="Tahun Terbit" class="form-control mb-2" required>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection