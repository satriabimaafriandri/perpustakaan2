<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'user';
    protected $primaryKey = 'UserID';

    protected $fillable = [
        'Username', 'Password', 'Email', 'NamaLengkap', 'Alamat', 'role'
    ];

    // Kolom password di tabel Anda adalah 'Password', Laravel butuh info ini
    public function getAuthPassword()
    {
        return $this->Password;
    }

    public $timestamps = false;
}