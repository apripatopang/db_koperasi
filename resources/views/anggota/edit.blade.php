@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Edit Data Anggota</h2>

    {{-- Tampilkan error validasi kalau ada --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM EDIT ANGGOTA --}}
    {{-- PERHATIKAN: action = route('anggota.update', $anggota->no_anggota) --}}
    <form action="{{ route('anggota.update', $anggota->no_anggota) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">No Anggota</label>
            <input
                type="text"
                name="no_anggota"
                class="form-control"
                value="{{ old('no_anggota', $anggota->no_anggota) }}"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Anggota</label>
            <input
                type="text"
                name="nama_anggota"
                class="form-control"
                value="{{ old('nama_anggota', $anggota->nama_anggota) }}"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea
                name="alamat"
                class="form-control"
                rows="2"
            >{{ old('alamat_anggota', $anggota->alamat_anggota) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">No HP</label>
            <input
                type="text"
                name="no_hp"
                class="form-control"
                value="{{ old('no_hp_anggota', $anggota->no_hp_anggota) }}"
            >
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Perubahan
        </button>
        <a href="{{ route('anggota.index') }}" class="btn btn-secondary">
            Batal / Kembali
        </a>
    </form>
</div>
@endsection
