<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;


class AnggotaController extends Controller
{
    /**
     * TAMPILKAN DAFTAR ANGGOTA
     * route: GET /anggota  (nama route: anggota.index)
     */
    public function index()
    {
        // ambil semua data anggota
        $anggota = Anggota::orderBy('no_anggota')->get();

        // kirim ke view resources/views/anggota/index.blade.php
        return view('anggota.index', compact('anggota'));
    }

    /**
     * FORM TAMBAH ANGGOTA
     * route: GET /anggota/create  (nama route: anggota.create)
     */
    public function create()
    {
        return view('anggota.create');
    }

    /**
     * SIMPAN ANGGOTA BARU
     * route: POST /anggota  (nama route: anggota.store)
     */
    public function store(Request $request)
{
    // validasi sesuai nama kolom di tabel
    $validated = $request->validate([
        'no_anggota'      => 'required|string|max:50',
        'nama_anggota'    => 'required|string|max:100',
        'alamat_anggota'  => 'nullable|string',
        'no_hp_anggota'   => 'nullable|string|max:20',
    ]);

    // simpan ke tabel anggota
    Anggota::create($validated);

    return redirect()
        ->route('anggota.index')
        ->with('success', 'Data anggota berhasil ditambahkan.');
}


    /**
     * FORM EDIT ANGGOTA
     * route: GET /anggota/{id}/edit  (nama route: anggota.edit)
     */
    public function edit($id)
{
    // karena primary key = no_anggota
    $anggota = Anggota::where('no_anggota', $id)->firstOrFail();

    return view('anggota.edit', compact('anggota'));
}


    /**
     * UPDATE ANGGOTA
     * route: PUT /anggota/{id}  (nama route: anggota.update)
     */
    public function update(Request $request, $id)
{
    // cari data berdasarkan no_anggota di URL
    $anggota = Anggota::where('no_anggota', $id)->first();

    if (! $anggota) {
        return redirect()
            ->route('anggota.index')
            ->with('error', 'Data anggota tidak ditemukan.');
    }

    // nama field HARUS sama dengan nama kolom di tabel
    $validated = $request->validate([
        'no_anggota'      => 'required|string|max:50',
        'nama_anggota'    => 'required|string|max:100',
        'alamat_anggota'  => 'nullable|string',
        'no_hp_anggota'   => 'nullable|string|max:20',
    ]);

    // UPDATE DATA
    $anggota->update($validated);

    return redirect()
        ->route('anggota.index')
        ->with('success', 'Data anggota berhasil diperbarui.');
}




    /**
     * HAPUS ANGGOTA
     * route: DELETE /anggota/{id}  (nama route: anggota.destroy)
     */
    public function destroy($id)
{
    // sama, cari pakai no_anggota
    $anggota = Anggota::where('no_anggota', $id)->firstOrFail();
    $anggota->delete();

    return redirect()
        ->route('anggota.index')
        ->with('success', 'Data anggota berhasil dihapus.');
}


    /**
     * CEK DATA ANGGOTA (UNTUK UMUM)
     * route: GET /cek-anggota  (nama route: cek-anggota)
     *
     * Fitur:
     * - cari anggota berdasarkan No Anggota / Nama
     * - tampilkan ringkasan transaksi:
     *   total simpanan, total pinjaman, total angsuran,
     *   sisa hutang, hutang setelah dikurangi simpanan.
     */
 public function cekAnggota(Request $request)
{
    // ambil isi kotak pencarian (q)
    $q = $request->input('q');

    // siapkan variabel awal (default kosong / 0)
    $anggota = null;
    $transaksi = collect(); // koleksi kosong
    $totalSimpanan = 0;
    $totalPinjaman = 0;
    $totalAngsuran = 0;
    $sisaHutang = 0;
    $hutangSetelahSimpanan = 0;

    // kalau user sudah mengetik sesuatu
    if ($q) {
        // cari anggota berdasarkan no_anggota ATAU nama_anggota
        $anggota = Anggota::where('no_anggota', 'like', '%' . $q . '%')
            ->orWhere('nama_anggota', 'like', '%' . $q . '%')
            ->first();

        // kalau anggotanya ketemu
        if ($anggota) {
            // ambil data transaksi + total nominal dari RINCIAN TRANSAKSI
            // CATAT: di sini kita pakai kolom "jumlah" saja (BUKAN jumlah_1, jumlah_2, dst)
            $transaksi = DB::table('transaksi')
                ->leftJoin('rincian_transaksi', 'rincian_transaksi.id_transaksi', '=', 'transaksi.id')
                ->select(
                    'transaksi.id',
                    'transaksi.tanggal_transaksi',
                    'transaksi.no_anggota',
                    'transaksi.kode_jenis',
                    'transaksi.catatan_tambahan',
                    DB::raw('SUM(rincian_transaksi.jumlah) AS total_nominal')
                )
                ->where('transaksi.no_anggota', $anggota->no_anggota)
                ->groupBy(
                    'transaksi.id',
                    'transaksi.tanggal_transaksi',
                    'transaksi.no_anggota',
                    'transaksi.kode_jenis',
                    'transaksi.catatan_tambahan'
                )
                ->orderBy('transaksi.tanggal_transaksi', 'asc')
                ->get();

            // hitung total simpanan (kode_jenis = SIMP)
            $totalSimpanan = $transaksi
                ->where('kode_jenis', 'SIMP')
                ->sum('total_nominal');

            // hitung total pinjaman (kode_jenis = PINJ)
            $totalPinjaman = $transaksi
                ->where('kode_jenis', 'PINJ')
                ->sum('total_nominal');

            // hitung total angsuran (kode_jenis = ANGS)
            $totalAngsuran = $transaksi
                ->where('kode_jenis', 'ANGS')
                ->sum('total_nominal');

            // sisa hutang = total pinjaman - total angsuran
            $sisaHutang = $totalPinjaman - $totalAngsuran;
            if ($sisaHutang < 0) {
                $sisaHutang = 0;
            }

            // hutang setelah dikurangi simpanan
            $hutangSetelahSimpanan = $sisaHutang - $totalSimpanan;
            if ($hutangSetelahSimpanan < 0) {
                $hutangSetelahSimpanan = 0;
            }
        }
    }

    // kirim ke view cek.blade.php
    return view('anggota.cek', compact(
        'q',
        'anggota',
        'transaksi',
        'totalSimpanan',
        'totalPinjaman',
        'totalAngsuran',
        'sisaHutang',
        'hutangSetelahSimpanan'
    ));
}
}