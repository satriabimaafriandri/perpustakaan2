<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    // Memberitahu Laravel nama tabelnya adalah 'buku' (bukan 'bukus')
    protected $table = 'buku';

    // Memberitahu Laravel primary key-nya adalah 'BukuID'
    protected $primaryKey = 'BukuID';

    // Daftar kolom yang boleh diisi manual
    protected $fillable = ['Judul', 'Penulis', 'Penerbit', 'TahunTerbit'];
}