<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota Koperasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 20px auto;
            background: #f5f7fb;
        }
        h1 {
            text-align: left;
            color: #111827;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .btn {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }
        .btn-primary {
            background: #2563eb;
            color: #fff;
        }
        .btn-secondary {
            background: #6b7280;
            color: #fff;
        }
        .btn-warning {
            background: #f59e0b;
            color: #111827;
        }
        .btn-danger {
            background: #dc2626;
            color: #fff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            padding: 8px 10px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }
        th {
            background: #e5e7eb;
            text-align: left;
        }
        .alert {
            padding: 8px 10px;
            background: #bbf7d0;
            color: #166534;
            border-radius: 4px;
            margin-bottom: 10px;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="top-bar">
    <div>
        <a href="{{ route('beranda') }}" class="btn btn-secondary">← Kembali ke Beranda</a>
    </div>
    <div>
        <a href="{{ route('anggota.create') }}" class="btn btn-primary">+ Tambah Anggota</a>
    </div>
</div>

<h1>Data Anggota Koperasi</h1>

@if (session('success'))
    <div class="alert">
        {{ session('success') }}
    </div>
@endif

<table>
    <thead>
    <tr>
        <th>No</th>
        <th>No Anggota</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>No HP</th>
        <th>Aksi</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($anggota as $index => $a)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $a->no_anggota }}</td>
            <td>{{ $a->nama_anggota ?? '-' }}</td>
            <td>{{ $a->alamat_anggota ?? '-' }}</td>
            <td>{{ $a->no_hp_anggota ?? '-' }}</td>
            <td>
                 {{-- TOMBOL EDIT --}}
    <a href="{{ route('anggota.edit', $a->no_anggota) }}" class="btn btn-warning btn-sm">
        Edit
    </a>

    <form action="{{ route('anggota.destroy', $a->no_anggota) }}"
          method="POST"
          style="display:inline-block"
          onsubmit="return confirm('Yakin mau hapus anggota ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">
            Hapus
        </button>
    </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center">Belum ada data anggota.</td>
        </tr>
    @endforelse
    </tbody>
</table>

</body>
</html>
