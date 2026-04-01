<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;

class BukuController extends Controller
{
    public function index() {
        $buku = Buku::all();
        return view('buku.index', compact('buku'));
    }

    public function store(Request $request) {
        $request->validate(['Judul' => 'required', 'Penulis' => 'required', 'Penerbit' => 'required', 'TahunTerbit' => 'required']);
        Buku::create($request->all());
        return redirect()->back()->with('success', 'Buku berhasil ditambah');
    }

    public function update(Request $request, $id) {
        $buku = Buku::findOrFail($id);
        $buku->update($request->all());
        return redirect()->back()->with('success', 'Buku berhasil diupdate');
    }

    public function destroy($id) {
        Buku::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Buku berhasil dihapus');
    }

    public function laporan() {
        $peminjaman = Peminjaman::with(['user', 'buku'])->get();
        return view('buku.laporan', compact('peminjaman'));
    }
}