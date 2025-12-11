<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Transaksi Koperasi</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 1000px; 
            margin: 20px auto; 
            background: #e5e7eb;
        }
        h1 { 
            text-align: center; 
            color: #111827;
        }
        .top-bar {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 15px;
        }
        a.btn {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            color: #ffffff;
            font-weight: 600;
            font-size: 14px;
        }
        .btn-blue   { background: #3b82f6; }
        .btn-blue:hover { background: #2563eb; }
        .btn-gray   { background: #6b7280; }
        .btn-gray:hover { background: #4b5563; }
        .btn-green  { background: #10b981; }
        .btn-green:hover { background: #059669; }

        .box { 
            background: #ffffff; 
            border-radius: 10px; 
            padding: 20px; 
            margin-bottom: 15px; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border-left: 5px solid #3b82f6;
        }
        label { 
            display: block; 
            margin-top: 8px; 
            font-weight: 600;
            color: #374151;
        }
        input[type="text"], input[type="date"], select, textarea {
            width: 100%;
            padding: 6px;
            box-sizing: border-box;
            border-radius: 5px;
            border: 1px solid #d1d5db;
            margin-top: 4px;
        }
        .row-detail { 
            display: grid; 
            grid-template-columns: 1fr 1fr 1fr; 
            gap: 10px; 
        }
        .row-detail label { 
            margin-top: 0; 
        }
        button {
            padding: 8px 16px;
            border-radius: 8px;
            border: none;
            background: #3b82f6;
            color: white;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover {
            background: #2563eb;
        }
        .btn-secondary {
            background: #10b981;
            text-decoration: none;
            display: inline-block;
            padding: 6px 12px;
            border-radius: 8px;
            color: white;
            font-size: 14px;
            margin-left: 10px;
        }
        .btn-secondary:hover {
            background: #059669;
        }
        .alert { 
            padding: 10px; 
            margin-bottom: 15px; 
            border-radius: 5px; 
        }
        .alert-success { 
            background: #d1fae5; 
            color: #065f46; 
        }
        .alert-error { 
            background: #fee2e2; 
            color: #991b1b; 
        }
    </style>
</head>
<body>

<h1>Form Input Transaksi Koperasi</h1>

{{-- MENU ATAS --}}
<div class="top-bar">
    <a href="{{ route('transaksi.create') }}" class="btn btn-blue">+ Input Transaksi</a>
    <a href="{{ route('transaksi.index') }}" class="btn btn-gray">Daftar & Edit Transaksi</a>
    <a href="{{ route('anggota.index') }}" class="btn btn-green">Daftar & Edit Anggota</a>
</div>

{{-- Pesan sukses / error --}}
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

{{-- Error validasi --}}
@if ($errors->any())
    <div class="alert alert-error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('transaksi.store') }}" method="post">
    @csrf

    <div class="box">
        <h3>Data Utama Transaksi</h3>

        <label>Tanggal Transaksi</label>
        <input type="date" name="tanggal_transaksi" value="{{ old('tanggal_transaksi') }}" required>

        <label>
            Anggota 
            <a href="{{ route('anggota.create') }}" class="btn-secondary">+ Tambah Anggota</a>
        </label>
        <select name="no_anggota" required>
            <option value="">-- pilih anggota --</option>
            @foreach ($anggota as $a)
                <option value="{{ $a->no_anggota }}" {{ old('no_anggota') == $a->no_anggota ? 'selected' : '' }}>
                    {{ $a->no_anggota }} - {{ $a->nama_anggota }}
                </option>
            @endforeach
        </select>

        <label>Jenis Transaksi</label>
        <select name="kode_jenis" required>
            <option value="">-- pilih jenis --</option>
            @foreach ($jenis as $j)
                <option value="{{ $j->kode_jenis }}" {{ old('kode_jenis') == $j->kode_jenis ? 'selected' : '' }}>
                    {{ $j->nama_jenis }}
                </option>
            @endforeach
        </select>

        <label>Petugas Input</label>
        <select name="id_petugas" required>
            <option value="">-- pilih petugas --</option>
            @foreach ($petugas as $p)
                <option value="{{ $p->id }}" {{ old('id_petugas') == $p->id ? 'selected' : '' }}>
                    {{ $p->nama_petugas }}
                </option>
            @endforeach
        </select>

        <label>Catatan Tambahan</label>
        <textarea name="catatan_tambahan" rows="3">{{ old('catatan_tambahan') }}</textarea>
    </div>

    <div class="box">
        <h3>Penjamin (Opsional, untuk pinjaman)</h3>

        <label>Penjamin 1</label>
        <select name="penjamin1">
            <option value="">-- tidak ada --</option>
            @foreach ($penjamin as $pj)
                <option value="{{ $pj->id }}" {{ old('penjamin1') == $pj->id ? 'selected' : '' }}>
                    {{ $pj->nama_penjamin }} ({{ $pj->no_hp_penjamin }})
                </option>
            @endforeach
        </select>

        <label>Penjamin 2</label>
        <select name="penjamin2">
            <option value="">-- tidak ada --</option>
            @foreach ($penjamin as $pj)
                <option value="{{ $pj->id }}" {{ old('penjamin2') == $pj->id ? 'selected' : '' }}>
                    {{ $pj->nama_penjamin }} ({{ $pj->no_hp_penjamin }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="box">
        <h3>Rincian Sumber Dana (Jumlah, Metode, Sumber)</h3>
        <p>Isi bisa sampai 3 baris (Jumlah 1/2/3, Metode, Sumber Dana). Kalau cuma 1, isi baris pertama saja.</p>

        {{-- Detail 1 --}}
        <h4>Detail 1</h4>
        <div class="row-detail">
            <div>
                <label>Jumlah 1</label>
                <input type="text" name="jumlah_1" class="jumlah-input"
                       value="{{ old('jumlah_1') }}">
            </div>
            <div>
                <label>Metode 1</label>
                <select name="metode_1">
                    <option value="">-- pilih --</option>
                    <option value="Tunai" {{ old('metode_1') == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                    <option value="Transfer" {{ old('metode_1') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                </select>
            </div>
            <div>
                <label>Sumber Dana 1</label>
                <input type="text" name="sumber_1" value="{{ old('sumber_1') }}" placeholder="misal: Gaji Bulanan">
            </div>
        </div>

        {{-- Detail 2 --}}
        <h4>Detail 2</h4>
        <div class="row-detail">
            <div>
                <label>Jumlah 2</label>
                <input type="text" name="jumlah_2" class="jumlah-input"
                       value="{{ old('jumlah_2') }}">
            </div>
            <div>
                <label>Metode 2</label>
                <select name="metode_2">
                    <option value="">-- pilih --</option>
                    <option value="Tunai" {{ old('metode_2') == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                    <option value="Transfer" {{ old('metode_2') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                </select>
            </div>
            <div>
                <label>Sumber Dana 2</label>
                <input type="text" name="sumber_2" value="{{ old('sumber_2') }}" placeholder="misal: Tabungan">
            </div>
        </div>

        {{-- Detail 3 --}}
        <h4>Detail 3</h4>
        <div class="row-detail">
            <div>
                <label>Jumlah 3</label>
                <input type="text" name="jumlah_3" class="jumlah-input"
                       value="{{ old('jumlah_3') }}">
            </div>
            <div>
                <label>Metode 3</label>
                <select name="metode_3">
                    <option value="">-- pilih --</option>
                    <option value="Tunai" {{ old('metode_3') == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                    <option value="Transfer" {{ old('metode_3') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                </select>
            </div>
            <div>
                <label>Sumber Dana 3</label>
                <input type="text" name="sumber_3" value="{{ old('sumber_3') }}" placeholder="misal: Bantuan Keluarga">
            </div>
        </div>
    </div>

    <button type="submit">Simpan Transaksi</button>

</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function formatRupiah(angka) {
        // buang semua karakter non-angka
        let number_string = (angka || '').replace(/\D/g, '');
        if (number_string === '') return '';
        // kasih titik tiap 3 digit
        return number_string.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    document.querySelectorAll('.jumlah-input').forEach(function (input) {
        // format ulang kalau ada value awal
        if (input.value) {
            input.value = formatRupiah(input.value);
        }

        input.addEventListener('input', function () {
            this.value = formatRupiah(this.value);
        });
    });
});
</script>

</body>
</html>
