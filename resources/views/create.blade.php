@extends('layouts.app')

@section('title', 'Tambah pegawai')

@section('inline_errors', '1')

@section('content')
<a href="{{ route('index') }}" class="back-link"><svg class="icon icon-sm"><use href="#i-arrow-left"/></svg>Kembali ke daftar</a>

<div class="form-panel panel">
    <h1 class="h4 mb-1">Tambah pegawai</h1>
    <p class="text-muted mb-4">Pegawai baru otomatis berstatus Absen sampai kehadirannya dicatat.</p>
    <form action="{{ route('pegawai.store') }}" method="post">
        @csrf
        <input-component for="nama_pegawai" name="nama_pegawai" id="nama_pegawai" required
                         value="{{ old('nama_pegawai') }}"
                         error="{{ $errors->first('nama_pegawai') }}">Nama pegawai</input-component>
        <div class="d-flex justify-content-end gap-2 mt-4">
            <a-btn-component href="{{ route('index') }}" variant="outline-secondary">Batal</a-btn-component>
            <btn-component type="submit" icon="check">Simpan</btn-component>
        </div>
    </form>
</div>
@endsection