<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    // Nama tabel di database
    protected $table = 'transaksi';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'tanggal_transaksi',
        'no_anggota',
        'kode_jenis',
        'id_petugas',
        'catatan_tambahan',
    ];

    public function anggota()
    {
        // relasi balik ke anggota, pakai no_anggota
        return $this->belongsTo(Anggota::class, 'no_anggota', 'no_anggota');
    }
}
