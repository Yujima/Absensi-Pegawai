@extends('layouts.app')

@section('title', 'Ubah pegawai')

@section('inline_errors', '1')

@section('content')
<a href="{{ route('index') }}" class="back-link"><svg class="icon icon-sm"><use href="#i-arrow-left"/></svg>Kembali ke daftar</a>

<div class="form-panel panel">
    <h1 class="h4 mb-1">Ubah data pegawai</h1>
    <p class="text-muted mb-4">Perubahan nama tidak memengaruhi riwayat kehadiran yang sudah tercatat.</p>
    <form action="{{ route('pegawai.update', $pegawai->id) }}" method="post">
        @csrf
        @method('PUT')
        <input-component for="nama_pegawai" name="nama_pegawai" id="nama_pegawai" required
                         value="{{ old('nama_pegawai', $pegawai->nama_pegawai) }}"
                         error="{{ $errors->first('nama_pegawai') }}">Nama pegawai</input-component>
        <input-component for="keterangan" name="keterangan" id="keterangan"
                         value="{{ old('keterangan', $pegawai->keterangan) }}"
                         error="{{ $errors->first('keterangan') }}"
                         hint="Catatan singkat, misalnya jabatan atau bagian.">Keterangan</input-component>
        <div class="d-flex justify-content-end gap-2 mt-4">
            <a-btn-component href="{{ route('index') }}" variant="outline-secondary">Batal</a-btn-component>
            <btn-component type="submit" icon="check">Simpan perubahan</btn-component>
        </div>
    </form>
</div>
@endsection