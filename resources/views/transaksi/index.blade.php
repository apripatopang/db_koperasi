<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Transaksi Koperasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            margin: 0;
            padding: 0;
        }

        .page {
            max-width: 1100px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 10px;
            padding: 20px 25px 35px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 5px;
            font-size: 26px;
            color: #111827;
        }

        p.desc {
            margin-top: 0;
            margin-bottom: 18px;
            color: #6b7280;
            font-size: 14px;
        }

        .top-actions {
            margin-bottom: 15px;
        }

        .btn-nav {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            margin-right: 6px;
        }

        .btn-secondary {
            background: #6b7280;
            color: #ffffff;
        }

        .btn-primary {
            background: #2563eb;
            color: #ffffff;
        }

        .btn-outline {
            border: 1px solid #4b5563;
            color: #111827;
            background: #ffffff;
        }

        .btn-print {
            float: right;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th, td {
            border-bottom: 1px solid #e5e7eb;
            padding: 8px 10px;
            text-align: left;
        }

        th {
            background: #f3f4f6;
            font-weight: 600;
            color: #374151;
        }

        tr:nth-child(even) td {
            background: #f9fafb;
        }

        .text-center {
            text-align: center;
        }
            /* --- Tombol kecil di kolom Aksi --- */
    .btn {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 12px;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-sm {
        font-size: 12px;
        padding: 4px 10px;
    }

    .btn-success {
        background-color: #16a34a; /* hijau */
        color: #ffffff;
    }

    .btn-success:hover {
        background-color: #15803d;
    }

    .btn-danger {
        background-color: #dc2626; /* merah */
        color: #ffffff;
    }

    .btn-danger:hover {
        background-color: #b91c1c;
    }

    </style>
</head>
<body>
<div class="page">
    <h1>Daftar Transaksi Koperasi</h1>
    <p class="desc">Semua data simpanan, pinjaman, dan angsuran yang sudah tercatat.</p>

    <div class="top-actions">
        <a href="{{ route('beranda') }}" class="btn btn-secondary">Kembali ke Beranda</a>
        <a href="{{ route('transaksi.create') }}" class="btn-nav btn-primary">+ Input Transaksi</a>
        <a href="{{ route('anggota.index') }}" class="btn-nav btn-outline">Lihat Data Anggota</a>

        <button onclick="window.print()" class="btn-nav btn-outline btn-print">
            Cetak Halaman
        </button>
    </div>

    <table>
        <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Anggota</th>
            <th>Jenis</th>
            <th>Petugas</th>
            <th>Total Jumlah</th>
            <th>Catatan</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($transaksi as $index => $t)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $t->tanggal_transaksi ?? '-' }}</td>
                <td>{{ $t->no_anggota ?? '' }}{{ isset($t->nama_anggota) ? ' - '.$t->nama_anggota : '' }}</td>
                <td>{{ $t->nama_jenis ?? $t->jenis ?? '-' }}</td>
                <td>{{ $t->nama_petugas ?? $t->petugas ?? '-' }}</td>
                <td>Rp {{ number_format($t->total_jumlah, 0, ',', '.') }}</td>

                <td>{{ $t->catatan_tambahan ?? $t->catatan ?? '-' }}</td>
                <td>
    <a href="{{ route('transaksi.edit', $t->id) }}"
       class="btn btn-success btn-sm">
        Edit
    </a>

    <form action="{{ route('transaksi.destroy', $t->id) }}"
          method="POST"
          style="display:inline-block; margin-left: 4px;">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
            Hapus
        </button>
    </form>
</td>




            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center">Belum ada transaksi.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
