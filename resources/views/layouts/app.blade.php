<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Koperasi Digital</title>

    {{-- Bootstrap CDN biar cepat --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f4f6;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .navbar-koperasi {
            background: #0f172a;
        }

        .navbar-koperasi .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.03em;
        }

        .navbar-koperasi .nav-link {
            color: #e5e7eb;
            font-weight: 500;
        }

        .navbar-koperasi .nav-link.active,
        .navbar-koperasi .nav-link:hover {
            color: #38bdf8;
        }

        .main-wrapper {
            padding-top: 90px; /* biar isi turun, tidak tertutup navbar */
            padding-bottom: 40px;
        }

        .btn-kembali {
            border-radius: 999px;
        }
    </style>
</head>
<body>
    {{-- NAVBAR UTAMA --}}
    <nav class="navbar navbar-expand-lg navbar-koperasi fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand text-white" href="{{ url('/') }}">
                <span class="badge bg-info text-dark me-2">K</span>
                Koperasi Digital
            </a>

            <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navKoperasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navKoperasi">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link @if(request()->is('/')) active @endif" href="{{ url('/') }}">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link @if(request()->is('transaksi*')) active @endif" href="{{ url('/transaksi') }}">
                            Transaksi
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link @if(request()->is('anggota*')) active @endif" href="{{ url('/anggota') }}">
                            Data Anggota
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link @if(request()->is('cek-anggota')) active @endif" href="{{ url('/cek-anggota') }}">
                            Cek Data Anggota
                        </a>
                    </li>

                    {{-- kalau belum ada route /logout, nanti tinggal disesuaikan --}}
                    <li class="nav-item ms-lg-3">
    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn-outline-light btn-sm">
            Logout
        </button>
    </form>
</li>

                </ul>
            </div>
        </div>
    </nav>

    {{-- KONTEN HALAMAN --}}
    <div class="main-wrapper">
        <div class="container">
            @yield('content')
        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
