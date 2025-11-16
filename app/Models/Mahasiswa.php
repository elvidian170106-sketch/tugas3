<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa'; // WAJIB agar laravel tidak cari "mahasiswas"

    protected $fillable = [
        'nama',
        'nim',
        'semester',
        'foto'
    ];
}
