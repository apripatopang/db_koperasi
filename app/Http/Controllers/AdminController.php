<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        // total anggota
        $totalAnggota = DB::table('anggota')->count();

        // total transaksi
        $totalTransaksi = DB::table('transaksi')->count();

        // total nominal simpanan, pinjaman, angsuran
        // NOTE: sesuaikan nama_jenis di tabel jenis_transaksi kamu
        $totalSimpanan = DB::table('transaksi')
            ->join('jenis_transaksi', 'transaksi.kode_jenis', '=', 'jenis_transaksi.kode_jenis')
            ->join('rincian_transaksi', 'transaksi.id', '=', 'rincian_transaksi.id_transaksi')
            ->where('jenis_transaksi.nama_jenis', 'Simpanan')
            ->sum('rincian_transaksi.jumlah');

        $totalPinjaman = DB::table('transaksi')
            ->join('jenis_transaksi', 'transaksi.kode_jenis', '=', 'jenis_transaksi.kode_jenis')
            ->join('rincian_transaksi', 'transaksi.id', '=', 'rincian_transaksi.id_transaksi')
            ->where('jenis_transaksi.nama_jenis', 'Pinjaman')
            ->sum('rincian_transaksi.jumlah');

        $totalAngsuran = DB::table('transaksi')
            ->join('jenis_transaksi', 'transaksi.kode_jenis', '=', 'jenis_transaksi.kode_jenis')
            ->join('rincian_transaksi', 'transaksi.id', '=', 'rincian_transaksi.id_transaksi')
            ->where('jenis_transaksi.nama_jenis', 'Angsuran')
            ->sum('rincian_transaksi.jumlah');

        // transaksi terbaru (5 terakhir)
        $transaksiTerbaru = DB::table('transaksi')
            ->join('anggota', 'transaksi.no_anggota', '=', 'anggota.no_anggota')
            ->join('jenis_transaksi', 'transaksi.kode_jenis', '=', 'jenis_transaksi.kode_jenis')
            ->join('petugas', 'transaksi.id_petugas', '=', 'petugas.id')
            ->leftJoin('rincian_transaksi', 'transaksi.id', '=', 'rincian_transaksi.id_transaksi')
            ->select(
                'transaksi.id',
                'transaksi.tanggal_transaksi',
                'anggota.nama_anggota',
                'jenis_transaksi.nama_jenis',
                'petugas.nama_petugas',
                DB::raw('COALESCE(SUM(rincian_transaksi.jumlah),0) as total_jumlah')
            )
            ->groupBy(
                'transaksi.id',
                'transaksi.tanggal_transaksi',
                'anggota.nama_anggota',
                'jenis_transaksi.nama_jenis',
                'petugas.nama_petugas'
            )
            ->orderBy('transaksi.tanggal_transaksi', 'desc')
            ->orderBy('transaksi.id', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'totalAnggota'     => $totalAnggota,
            'totalTransaksi'   => $totalTransaksi,
            'totalSimpanan'    => $totalSimpanan,
            'totalPinjaman'    => $totalPinjaman,
            'totalAngsuran'    => $totalAngsuran,
            'transaksiTerbaru' => $transaksiTerbaru,
        ]);
    }
}
