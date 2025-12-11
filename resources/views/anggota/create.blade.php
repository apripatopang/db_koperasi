<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Anggota Koperasi</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 600px; 
            margin: 20px auto; 
            background: #f3f4f6;
        }
        h1 { 
            text-align: center; 
            color: #1f2937;
        }
        .box { 
            background: #ffffff; 
            border-radius: 8px; 
            padding: 20px; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        label { 
            display: block; 
            margin-top: 10px; 
            font-weight: 600;
            color: #374151;
        }
        input[type="text"] {
            width: 100%;
            padding: 6px;
            margin-top: 4px;
            box-sizing: border-box;
            border-radius: 4px;
            border: 1px solid #d1d5db;
        }
        button {
            margin-top: 15px;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            background: #10b981;
            color: white;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover {
            background: #059669;
        }
        a.btn-back {
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            color: #2563eb;
        }
        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>

<h1>Tambah Anggota Baru</h1>

<div class="box">

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('anggota.store') }}" method="post">
        @csrf

        <label>No Anggota</label>
        <input type="text" name="no_anggota" value="{{ old('no_anggota') }}" placeholder="misal: A009" required>

        <label>Nama Anggota</label>
        <input type="text" name="nama_anggota" value="{{ old('nama_anggota') }}" required>

        <label>Alamat Anggota</label>
        <input type="text" name="alamat_anggota" value="{{ old('alamat_anggota') }}">

        <label>No HP Anggota</label>
        <input type="text" name="no_hp_anggota" value="{{ old('no_hp_anggota') }}">

        <button type="submit">Simpan Anggota</button>
    </form>

    <a href="{{ route('transaksi.create') }}" class="btn-back">← Kembali ke Form Transaksi</a>
</div>

</body>
</html>
