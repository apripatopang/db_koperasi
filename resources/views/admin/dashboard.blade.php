<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel Koperasi</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #e5e7eb;
            color: #111827;
        }

        /* NAVBAR ATAS */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 20;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 40px;
        }
        .nav-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo-circle {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            background: linear-gradient(135deg, #3b82f6, #06b6d4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-weight: 800;
            font-size: 16px;
        }
        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }
        .brand-text span:first-child {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .05em;
            color: #111827;
        }
        .brand-text span:last-child {
            font-size: 11px;
            color: #6b7280;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 18px;
            font-size: 13px;
        }
        .nav-menu a {
            text-decoration: none;
            color: #111827;
            font-weight: 600;
        }
        .nav-menu a:hover {
            color: #2563eb;
        }
        .nav-menu .divider {
            width: 1px;
            height: 18px;
            background: #e5e7eb;
        }
        .nav-login {
            text-decoration: none;
            padding: 5px 12px;
            border-radius: 999px;
            border: 1px solid #3b82f6;
            color: #3b82f6;
            font-size: 12px;
            font-weight: 600;
            background: transparent;
            cursor: pointer;
        }
        .nav-login:hover {
            background: #3b82f6;
            color: #ffffff;
        }

        /* HERO SECTION (BANNER BESAR) */
        .hero-wrapper {
            background: linear-gradient(120deg, #0f172a, #1e293b 45%, #111827 100%);
            color: #e5e7eb;
            padding: 30px 40px 40px;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .hero-left {
            flex: 1.1;
            min-width: 260px;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(15,23,42,0.6);
            border-radius: 999px;
            padding: 3px 10px;
            font-size: 11px;
            margin-bottom: 10px;
            border: 1px solid rgba(148,163,184,0.6);
        }
        .hero-badge-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #22c55e;
        }
        .hero-title {
            font-size: 28px;
            font-weight: 800;
            margin: 6px 0;
        }
        .hero-title span.highlight {
            color: #facc15;
        }
        .hero-sub {
            font-size: 14px;
            color: #e5e7eb;
            max-width: 420px;
            margin-bottom: 16px;
        }
        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 12px;
        }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 999px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }
        .btn-primary {
            background: #3b82f6;
            color: #f9fafb;
        }
        .btn-primary:hover { background: #2563eb; }
        .btn-ghost {
            background: transparent;
            color: #e5e7eb;
            border: 1px solid #64748b;
        }
        .btn-ghost:hover {
            background: rgba(15,23,42,0.7);
        }
        .hero-mini {
            font-size: 11px;
            color: #9ca3af;
        }

        .hero-right {
            flex: 0.9;
            min-width: 260px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .hero-card {
            position: relative;
            width: 320px;
            max-width: 100%;
            border-radius: 18px;
            background: radial-gradient(circle at top left, rgba(56,189,248,0.35), transparent 55%),
                        radial-gradient(circle at bottom right, rgba(59,130,246,0.4), transparent 55%),
                        #020617;
            padding: 16px 18px;
            box-shadow: 0 25px 60px rgba(15,23,42,0.9);
            border: 1px solid rgba(148,163,184,0.4);
            overflow: hidden;
        }
        .hero-card h3 {
            margin: 0 0 4px;
            font-size: 14px;
            color: #e5e7eb;
        }
        .hero-card p {
            margin: 0;
            font-size: 11px;
            color: #9ca3af;
        }
        .hero-chip-row {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 10px;
        }
        .chip {
            padding: 3px 8px;
            border-radius: 999px;
            font-size: 10px;
            background: rgba(15,23,42,0.85);
            border: 1px solid rgba(148,163,184,0.6);
            color: #e5e7eb;
        }
        .hero-card-footer {
            margin-top: 12px;
            border-top: 1px dashed rgba(148,163,184,0.6);
            padding-top: 8px;
            font-size: 11px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #cbd5f5;
        }

        .main-container {
            max-width: 1100px;
            margin: -20px auto 40px;
            padding: 0 15px;
        }

        /* KARTU RINGKASAN */
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        .card {
            background: #ffffff;
            border-radius: 14px;
            padding: 16px 18px;
            box-shadow: 0 10px 25px rgba(148,163,184,0.4);
            border: 1px solid #e5e7eb;
            position: relative;
            overflow: hidden;
        }
        .card::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: 0.06;
            background: radial-gradient(circle at top left, #f97316, transparent 55%);
        }
        .card h3 {
            margin: 0 0 8px;
            font-size: 15px;
            color: #6b7280;
        }
        .card .value {
            font-size: 24px;
            font-weight: 700;
            color: #111827;
        }
        .card .tag {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #9ca3af;
            margin-top: 6px;
        }

        .badge-pill {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 999px;
            font-size: 11px;
            background: #e5e7eb;
            color: #111827;
        }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-blue  { background: #dbeafe; color: #1d4ed8; }
        .badge-orange{ background: #ffedd5; color: #92400e; }

        .section-title {
            margin: 22px 0 10px;
            font-size: 16px;
            font-weight: 600;
            color: #111827;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 15px;
            align-items: stretch;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            background: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(148,163,184,0.35);
            border: 1px solid #e5e7eb;
        }
        th, td {
            padding: 8px 10px;
            border-bottom: 1px solid #e5e7eb;
        }
        th {
            background: #f9fafb;
            text-align: left;
            color: #6b7280;
        }
        tr:nth-child(even) td {
            background: #f9fafb;
        }
        tr:last-child td {
            border-bottom: none;
        }

        .flex-col {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .panel {
            background: #ffffff;
            border-radius: 14px;
            padding: 16px 18px;
            box-shadow: 0 10px 25px rgba(148,163,184,0.35);
            border: 1px solid #e5e7eb;
        }
        .panel h3 {
            margin: 0 0 8px;
            font-size: 15px;
            color: #111827;
        }
        .panel p {
            margin: 0 0 10px;
            font-size: 12px;
            color: #6b7280;
        }
        .quick-links-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        @media (max-width: 850px) {
            .hero-wrapper {
                padding: 20px;
            }
            .grid-2 {
                grid-template-columns: 1fr;
            }
            .navbar {
                padding: 8px 16px;
                flex-wrap: wrap;
                gap: 6px;
            }
            .nav-menu {
                font-size: 12px;
                gap: 10px;
            }
        }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<div class="navbar">
    <div class="nav-left">
        <div class="logo-circle">K</div>
        <div class="brand-text">
            <span>KOPERASI DIGITAL</span>
            <span>Simpan Pinjam Berbasis Web</span>
        </div>
    </div>
    {{-- ============ NAVBAR MENU ATAS ============ --}}
<div class="nav-menu">
    {{-- MENU HOME (BERANDA / DASHBOARD) --}}
    <a href="{{ route('beranda') }}">HOME</a>
    <div class="divider"></div>

    {{-- MENU TRANSAKSI --}}
    <a href="{{ route('transaksi.index') }}">TRANSAKSI</a>
    <div class="divider"></div>

    {{-- MENU DATA ANGGOTA --}}
    <a href="{{ route('anggota.index') }}">DATA ANGGOTA</a>
    <div class="divider"></div>

    {{-- MENU CEK DATA (UNTUK UMUM) --}}
    <a href="{{ route('cek-anggota') }}">CEK DATA</a>
    <div class="divider"></div>
</div>
{{-- ========== END NAVBAR MENU ATAS ========== --}}

        {{-- TOMBOL LOGOUT ADMIN --}}
<form action="{{ route('logout') }}" method="POST" style="margin:0;">
    @csrf
    <button type="submit" class="nav-login">LOGOUT</button>
</form>

    </div>
</div>

{{-- HERO / BANNER --}}
<div class="hero-wrapper" id="home">
    <div class="hero-left">
        <div class="hero-badge">
            <span class="hero-badge-dot"></span>
            <span>Aplikasi Koperasi Simpan Pinjam</span>
        </div>
        <div class="hero-title">
            Rekomendasi Layanan <span class="highlight">SIMPAN & PINJAM</span> Koperasi Anda
        </div>
        <div class="hero-sub">
            Kelola data anggota, simpanan, pinjaman, dan angsuran secara digital.
            Cepat, rapi, dan bisa dicek kapan saja tanpa tumpukan kertas.
        </div>
        <div class="hero-actions">
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary">Mulai Kelola Data</a>
            <a href="{{ route('transaksi.index') }}" class="btn btn-ghost">Lihat Semua Transaksi</a>
        </div>
        <div class="hero-mini">
            • Admin panel ini hanya untuk pengelola koperasi.  
            • Anggota bisa dicek datanya melalui menu <b>Cek Data</b> di bawah.
        </div>
    </div>

    <div class="hero-right">
        <div class="hero-card">
            <h3>Panel Admin Koperasi</h3>
            <p>Kontrol semua layanan simpan, pinjam, dan anggota dalam satu tampilan.</p>

            <div class="hero-chip-row">
                <span class="chip">Input Transaksi Cepat</span>
                <span class="chip">Data Anggota Tersimpan</span>
                <span class="chip">Riwayat Pinjaman</span>
                <span class="chip">Cetak Laporan</span>
            </div>

            <div class="hero-card-footer">
                <span>Mode: <b>Administrator</b></span>
                <span>Total Anggota: <b>{{ $totalAnggota }}</b></span>
            </div>
        </div>
    </div>
</div>

<div class="main-container">

    {{-- KARTU RINGKASAN --}}
    <div class="grid-3" id="layanan">
        <div class="card">
            <h3>Total Anggota</h3>
            <div class="value">{{ $totalAnggota }}</div>
            <div class="tag">Anggota yang terdaftar di koperasi</div>
        </div>
        <div class="card">
            <h3>Total Transaksi</h3>
            <div class="value">{{ $totalTransaksi }}</div>
            <div class="tag">Simpan, pinjam, dan angsuran yang tercatat</div>
        </div>
        <div class="card">
            <h3>Ringkasan Saldo (Rp)</h3>
            <div style="display:flex; flex-wrap:wrap; gap:6px; margin-top:6px;">
                <span class="badge-pill badge-green">
                    Simpanan: {{ number_format($totalSimpanan, 0, ',', '.') }}
                </span>
                <span class="badge-pill badge-orange">
                    Pinjaman: {{ number_format($totalPinjaman, 0, ',', '.') }}
                </span>
                <span class="badge-pill badge-blue">
                    Angsuran: {{ number_format($totalAngsuran, 0, ',', '.') }}
                </span>
            </div>
            <div class="tag">Total nominal berdasarkan jenis transaksi</div>
        </div>
    </div>

    {{-- DATA TERBARU + QUICK MENU --}}
    <div class="grid-2" id="data">

        {{-- TABEL TRANSAKSI TERBARU --}}
        <div>
            <div class="section-title">Transaksi Terbaru</div>
            <table>
                <thead>
                    <tr>
                        <th>Tgl</th>
                        <th>Anggota</th>
                        <th>Jenis</th>
                        <th>Petugas</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($transaksiTerbaru as $t)
                    <tr>
                        <td>{{ $t->tanggal_transaksi }}</td>
                        <td>{{ $t->nama_anggota }}</td>
                        <td>{{ $t->nama_jenis }}</td>
                        <td>{{ $t->nama_petugas }}</td>
                        <td>{{ number_format($t->total_jumlah, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('transaksi.edit', $t->id) }}" class="btn btn-ghost" style="font-size:11px;">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Belum ada transaksi.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- QUICK LINKS + PANDUAN --}}
        <div class="flex-col" id="panduan">
            <div class="panel">
                <h3>Kontrol Layanan Koperasi</h3>
                <p>Pilih menu di bawah ini untuk mengelola data simpanan, pinjaman, angsuran, dan anggota.</p>
                <div class="quick-links-row">
                    <a href="{{ route('transaksi.create') }}" class="btn btn-primary">+ Input Transaksi</a>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Lihat Semua Transaksi</a>
                    <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Lihat Data Anggota</a>
                    <a href="{{ route('anggota.create') }}" class="btn btn-primary">+ Tambah Anggota</a>
                </div>
            </div>

            <div class="panel">
                <h3>Panduan Singkat (Bahasa Bayi)</h3>
                <p style="line-height:1.6;">
                    • Kalau mau <b>setor simpanan / buat pinjaman baru</b>, klik tombol <b>+ Input Transaksi</b> di atas.<br>
                    • Kalau mau <b>lihat semua transaksi, edit, atau hapus</b>, buka <b>Lihat Semua Transaksi</b>.<br>
                    • Kalau mau <b>ubah data anggota</b> (nama, alamat, nomor HP), buka <b>Lihat Data Anggota</b>, lalu klik <b>Edit</b>.<br>
                    • Halaman ini sudah seperti <b>beranda resmi</b> aplikasi koperasi kamu. Cukup ingat link <b>127.0.0.1:8000</b>.
                </p>
            </div>
        </div>

    </div>

</div>

</body>
</html>
