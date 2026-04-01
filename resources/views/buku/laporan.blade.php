<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan - Perpustakaan Bima</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="container mt-5">
        <h2 class="text-center">LAPORAN PEMINJAMAN BUKU</h2>
        <h4 class="text-center mb-4">PERPUSTAKAAN BIMA</h4>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($peminjaman as $index => $p)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $p->user->NamaLengkap }}</td>
                    <td>{{ $p->buku->Judul }}</td>
                    <td>{{ $p->TanggalPeminjaman }}</td>
                    <td>{{ $p->StatusPeminjaman }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4 no-print">
            <button onclick="window.print()" class="btn btn-primary">Cetak Lagi</button>
            <a href="/dashboard" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</body>
</html>