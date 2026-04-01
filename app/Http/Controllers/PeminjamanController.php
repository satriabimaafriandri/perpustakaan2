<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    // Menampilkan buku yang bisa dipinjam dan riwayat pinjaman user tersebut
   public function index()
{
    $buku = Buku::all();
    $pinjamanSaya = Peminjaman::with('buku')
                    ->where('UserID', Auth::user()->UserID)
                    ->get();
    
    // Pastikan file ini ada di resources/views/peminjaman/index.blade.php
    return view('peminjaman.index', compact('buku', 'pinjamanSaya'));
}
    // Simpan Transaksi Pinjam
    public function store(Request $request)
    {
        Peminjaman::create([
            'UserID' => Auth::user()->UserID,
            'BukuID' => $request->BukuID,
            'TanggalPeminjaman' => now()->toDateString(),
            'TanggalPengembalian' => now()->addDays(7)->toDateString(),
            'StatusPeminjaman' => 'Dipinjam'
        ]);

        return redirect()->back()->with('success', 'Buku berhasil dipinjam!');
    }

    // Kembalikan Buku
    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['StatusPeminjaman' => 'Dikembalikan']);

        return redirect()->back()->with('success', 'Buku telah dikembalikan!');
    }
}