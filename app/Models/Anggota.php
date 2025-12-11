<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'anggota';

    // Kita pakai no_anggota sebagai "ID" utama (contoh: A001)
    protected $primaryKey = 'no_anggota';
    public $incrementing = false;   // karena bukan auto-increment angka
    protected $keyType = 'string';  // tipe primary key string (A001)

    // Kolom yang boleh diisi massal (create / update)
    protected $fillable = [
        'no_anggota',
        'nama_anggota',
        'alamat_anggota',
        'no_hp_anggota',
    ];
}
