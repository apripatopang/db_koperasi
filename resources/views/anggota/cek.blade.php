@extends('layouts.app')

@section('content')
<div class="container py-4 print-area">

    {{-- CSS khusus untuk tampilan ketika di-print --}}
    <style>
        @media print {
            /* Sembunyikan navbar, tombol, dan elemen yang kita beri class print-hide */
            .navbar,
            .btn,
            .print-hide,
            .alert {
                display: none !important;
            }

            body {
                background: #ffffff !important;
            }

            .print-area {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }
        }
    </style>

    <h2 class="mb-4">Cek Data Anggota Koperasi</h2>

    {{-- FORM PENCARIAN (disembunyikan saat print) --}}
    <form method="GET" action="{{ route('cek-anggota') }}" class="mb-3 print-hide">
        <div class="row g-2">
            <div class="col-md-8">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="contoh: A001 atau Andi"
                    value="{{ old('q', $q) }}"
                >
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    Cari Anggota
                </button>
            </div>
        </div>
        <small class="text-muted">
            Tips bahasa bayi: ketik misalnya <strong>A001</strong> atau <strong>Andi</strong>, lalu klik tombol <strong>Cari Anggota</strong>.
        </small>
    </form>

    {{-- JIKA ANGGOTA KETEMU --}}
    @if($anggota)
        {{-- DATA ANGGOTA --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Data Anggota</div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tr>
                        <th style="width: 200px;">No Anggota</th>
                        <td>{{ $anggota->no_anggota }}</td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>{{ $anggota->nama_anggota }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $anggota->alamat_anggota ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>No HP</th>
                        <td>{{ $anggota->no_hp_anggota ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- RINGKASAN TRANSAKSI --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Ringkasan Transaksi</div>
            <div class="card-body">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th style="width: 250px;">Total Simpanan</th>
                        <td>Rp {{ number_format($totalSimpanan, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Total Pinjaman</th>
                        <td>Rp {{ number_format($totalPinjaman, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Total Angsuran</th>
                        <td>Rp {{ number_format($totalAngsuran, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Sisa Hutang (Pinjaman - Angsuran)</th>
                        <td>Rp {{ number_format($sisaHutang, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="table-warning">
                        <th>Hutang Setelah Dipotong Simpanan</th>
                        <td class="fw-bold">
                            Rp {{ number_format($hutangSetelahSimpanan, 0, ',', '.') }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- RIWAYAT TRANSAKSI --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Riwayat Transaksi Anggota</div>
            <div class="card-body p-0">
                @if($transaksi->count())
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Jenis</th>
                                    <th>Nominal</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaksi as $t)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $t->tanggal_transaksi ?? '-' }}</td>
                                        <td>
                                            @if($t->kode_jenis == 'SIMP')
                                                Simpanan
                                            @elseif($t->kode_jenis == 'PINJ')
                                                Pinjaman
                                            @elseif($t->kode_jenis == 'ANGS')
                                                Angsuran
                                            @else
                                                {{ $t->kode_jenis }}
                                            @endif
                                        </td>
                                        <td>
                                            Rp {{ number_format($t->total_nominal ?? 0, 0, ',', '.') }}
                                        </td>
                                        <td>{{ $t->catatan_tambahan ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="p-3 mb-0">Belum ada transaksi tercatat untuk anggota ini.</p>
                @endif
            </div>
        </div>
    @else
        {{-- JIKA BELUM CARI / TIDAK KETEMU (disembunyikan saat print juga) --}}
        @if($q)
            <div class="alert alert-warning print-hide">
                Anggota dengan kata kunci <strong>{{ $q }}</strong> tidak ditemukan.
            </div>
        @else
            <div class="alert alert-info print-hide">
                Silakan cari anggota dulu dengan memasukkan <strong>No Anggota</strong> atau <strong>Nama</strong>.
            </div>
        @endif
    @endif

    {{-- Tombol bawah (tidak ikut tercetak karena class print-hide dan .btn disembunyikan saat print) --}}
    <div class="mt-3 print-hide">
        <a href="{{ route('beranda') }}" class="btn btn-secondary">
            ← Kembali ke Beranda
        </a>

        <button type="button"
                class="btn btn-outline-primary ms-2"
                onclick="window.print()">
            Cetak Halaman Ini
        </button>
    </div>
</div>
@endsection
