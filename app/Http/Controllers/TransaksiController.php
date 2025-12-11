<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    // DAFTAR TRANSAKSI
    public function index()
    {
        $transaksi = DB::table('transaksi')
            ->join('anggota', 'transaksi.no_anggota', '=', 'anggota.no_anggota')
            ->join('jenis_transaksi', 'transaksi.kode_jenis', '=', 'jenis_transaksi.kode_jenis')
            ->join('petugas', 'transaksi.id_petugas', '=', 'petugas.id')
            ->leftJoin('rincian_transaksi', 'transaksi.id', '=', 'rincian_transaksi.id_transaksi')
            ->select(
                'transaksi.*',
                'anggota.nama_anggota',
                'jenis_transaksi.nama_jenis',
                'petugas.nama_petugas',
                DB::raw('COALESCE(SUM(rincian_transaksi.jumlah),0) as total_jumlah')
            )
            ->groupBy(
                'transaksi.id',
                'transaksi.tanggal_transaksi',
                'transaksi.no_anggota',
                'transaksi.kode_jenis',
                'transaksi.id_petugas',
                'transaksi.catatan_tambahan',
                'transaksi.created_at',
                'transaksi.updated_at',
                'anggota.nama_anggota',
                'jenis_transaksi.nama_jenis',
                'petugas.nama_petugas'
            )
            ->orderBy('transaksi.tanggal_transaksi', 'desc')
            ->get();

        return view('transaksi.index', compact('transaksi'));
    }

    // FORM TAMBAH TRANSAKSI
    public function create()
    {
        $anggota  = DB::table('anggota')->orderBy('no_anggota')->get();
        $jenis    = DB::table('jenis_transaksi')->orderBy('kode_jenis')->get();
        $petugas  = DB::table('petugas')->orderBy('id')->get();
        $penjamin = DB::table('penjamin')->orderBy('id')->get();

        return view('transaksi.create', compact('anggota', 'jenis', 'petugas', 'penjamin'));
    }

    // SIMPAN TRANSAKSI BARU
    public function store(Request $request)
    {
        $request->validate([
            'tanggal_transaksi' => 'required|date',
            'no_anggota'        => 'required',
            'kode_jenis'        => 'required',
            'id_petugas'        => 'required',
        ]);

        DB::beginTransaction();

        try {
            $idTransaksi = DB::table('transaksi')->insertGetId([
                'tanggal_transaksi' => $request->tanggal_transaksi,
                'no_anggota'        => $request->no_anggota,
                'kode_jenis'        => $request->kode_jenis,
                'id_petugas'        => $request->id_petugas,
                'catatan_tambahan'  => $request->catatan_tambahan,
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);

            // simpan rincian 1-3 (jumlah sudah dibersihkan dari titik)
            for ($i = 1; $i <= 3; $i++) {
                $rawJumlah = $request->input("jumlah_$i");
                $metode    = $request->input("metode_$i");
                $sumber    = $request->input("sumber_$i");

                // buang semua karakter non-angka: "5.000.000" -> "5000000"
                $cleanJumlah = preg_replace('/\D/', '', $rawJumlah ?? '');

                if ($cleanJumlah !== '' && (int)$cleanJumlah > 0 && $metode) {
                    DB::table('rincian_transaksi')->insert([
                        'id_transaksi' => $idTransaksi,
                        'no_urut'      => $i,
                        'jumlah'       => (int)$cleanJumlah,
                        'metode'       => $metode,
                        'sumber_dana'  => $sumber,
                        'created_at'   => now(),
                        'updated_at'   => now(),
                    ]);
                }
            }

            // simpan penjamin
            if ($request->penjamin1) {
                DB::table('transaksi_penjamin')->insert([
                    'id_transaksi'    => $idTransaksi,
                    'id_penjamin'     => $request->penjamin1,
                    'urutan_penjamin' => 1,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }

            if ($request->penjamin2) {
                DB::table('transaksi_penjamin')->insert([
                    'id_transaksi'    => $idTransaksi,
                    'id_penjamin'     => $request->penjamin2,
                    'urutan_penjamin' => 2,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }

            DB::commit();

            return redirect()
                ->route('transaksi.index')
                ->with('success', 'Transaksi baru berhasil disimpan.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()
                ->with('error', 'Terjadi kesalahan: '.$e->getMessage())
                ->withInput();
        }
    }

    // FORM EDIT TRANSAKSI
    public function edit($id)
    {
        $transaksi = DB::table('transaksi')->where('id', $id)->first();

        if (! $transaksi) {
            return redirect()
                ->route('transaksi.index')
                ->with('error', 'Data transaksi tidak ditemukan.');
        }

        // list dropdown
        $anggota  = DB::table('anggota')->orderBy('no_anggota')->get();
        $jenis    = DB::table('jenis_transaksi')->orderBy('kode_jenis')->get();
        $petugas  = DB::table('petugas')->orderBy('id')->get();
        $penjamin = DB::table('penjamin')->orderBy('id')->get();

        // rincian 1-3
        $rincian = DB::table('rincian_transaksi')
            ->where('id_transaksi', $id)
            ->orderBy('no_urut')
            ->get();

        $detail = [];
        foreach ($rincian as $r) {
            $detail[$r->no_urut] = $r;
        }

        // penjamin 1-2
        $pj = DB::table('transaksi_penjamin')
            ->where('id_transaksi', $id)
            ->orderBy('urutan_penjamin')
            ->get();

        $penjamin1 = null;
        $penjamin2 = null;

        foreach ($pj as $p) {
            if ($p->urutan_penjamin == 1) {
                $penjamin1 = $p->id_penjamin;
            } elseif ($p->urutan_penjamin == 2) {
                $penjamin2 = $p->id_penjamin;
            }
        }

        return view('transaksi.edit', [
            'transaksi' => $transaksi,
            'anggota'   => $anggota,
            'jenis'     => $jenis,
            'petugas'   => $petugas,
            'penjamin'  => $penjamin,
            'detail'    => $detail,
            'penjamin1' => $penjamin1,
            'penjamin2' => $penjamin2,
        ]);
    }

    // UPDATE TRANSAKSI
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_transaksi' => 'required|date',
            'no_anggota'        => 'required',
            'kode_jenis'        => 'required',
            'id_petugas'        => 'required',
        ]);

        DB::beginTransaction();

        try {
            // update header
            DB::table('transaksi')
                ->where('id', $id)
                ->update([
                    'tanggal_transaksi' => $request->tanggal_transaksi,
                    'no_anggota'        => $request->no_anggota,
                    'kode_jenis'        => $request->kode_jenis,
                    'id_petugas'        => $request->id_petugas,
                    'catatan_tambahan'  => $request->catatan_tambahan,
                    'updated_at'        => now(),
                ]);

            // hapus rincian lama
            DB::table('rincian_transaksi')
                ->where('id_transaksi', $id)
                ->delete();

            // isi lagi dari form (dengan jumlah yang sudah dibersihkan)
            for ($i = 1; $i <= 3; $i++) {
                $rawJumlah = $request->input("jumlah_$i");
                $metode    = $request->input("metode_$i");
                $sumber    = $request->input("sumber_$i");

                $cleanJumlah = preg_replace('/\D/', '', $rawJumlah ?? '');

                if ($cleanJumlah !== '' && (int)$cleanJumlah > 0 && $metode) {
                    DB::table('rincian_transaksi')->insert([
                        'id_transaksi' => $id,
                        'no_urut'      => $i,
                        'jumlah'       => (int)$cleanJumlah,
                        'metode'       => $metode,
                        'sumber_dana'  => $sumber,
                        'created_at'   => now(),
                        'updated_at'   => now(),
                    ]);
                }
            }

            // hapus penjamin lama
            DB::table('transaksi_penjamin')
                ->where('id_transaksi', $id)
                ->delete();

            // isi lagi dari form
            if ($request->penjamin1) {
                DB::table('transaksi_penjamin')->insert([
                    'id_transaksi'    => $id,
                    'id_penjamin'     => $request->penjamin1,
                    'urutan_penjamin' => 1,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }

            if ($request->penjamin2) {
                DB::table('transaksi_penjamin')->insert([
                    'id_transaksi'    => $id,
                    'id_penjamin'     => $request->penjamin2,
                    'urutan_penjamin' => 2,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }

            DB::commit();

            return redirect()
                ->route('transaksi.index')
                ->with('success', 'Transaksi berhasil diperbarui.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()
                ->with('error', 'Terjadi kesalahan: '.$e->getMessage())
                ->withInput();
        }
    }

    // HAPUS TRANSAKSI
    public function destroy($id)
    {
        try {
            DB::table('transaksi')
                ->where('id', $id)
                ->delete();

            return redirect()
                ->route('transaksi.index')
                ->with('success', 'Transaksi berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('transaksi.index')
                ->with('error', 'Gagal menghapus transaksi: '.$e->getMessage());
        }
    }
}
