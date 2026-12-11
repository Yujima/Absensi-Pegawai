@extends('layouts.app')

@section('title', $judul)

@section('content')

<div v-pre>
    <div class="d-flex flex-wrap justify-content-between align-items-start my-3 gap-2">
        <div>
            <h1 class="h3 mb-1">{{ $judul }}</h1>
            <p class="text-muted mb-0">Periode: {{ $periode }}</p>
        </div>
        <div class="d-flex gap-2 d-print-none">
            <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Cetak</button>
            <a href="{{ $unduh }}" class="btn btn-success">Unduh CSV</a>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3 d-print-none">
        <div class="btn-group">
            <a href="{{ $sebelumnya }}" class="btn btn-outline-primary">&laquo; Sebelumnya</a>
            @if ($berikutnya)
            <a href="{{ $berikutnya }}" class="btn btn-outline-primary">Berikutnya &raquo;</a>
            @else
            <span class="btn btn-outline-primary disabled">Berikutnya &raquo;</span>
            @endif
        </div>
        <form method="GET" action="{{ $filter['aksi'] }}" class="d-flex align-items-end gap-2">
            <div>
                <label for="{{ $filter['nama'] }}" class="form-label mb-1">{{ $filter['label'] }}</label>
                <input type="{{ $filter['tipe'] }}" id="{{ $filter['nama'] }}" name="{{ $filter['nama'] }}" value="{{ $filter['nilai'] }}" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Tampilkan</button>
        </form>
    </div>

    @php
        $ringkasan = $laporan['ringkasan'];
    @endphp
    <div class="row g-3 mb-3 text-center">
        <div class="col-6 col-md-3">
            <div class="card p-2 h-100"><div class="small text-muted">Hari kerja berjalan</div><div class="h4 mb-0">{{ $laporan['hari_kerja_total'] }}</div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-2 h-100"><div class="small text-muted">Rata-rata kehadiran</div><div class="h4 mb-0">{{ $ringkasan['persen'] === null ? '-' : $ringkasan['persen'] . '%' }}</div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-2 h-100"><div class="small text-muted">Total absen</div><div class="h4 mb-0">{{ $ringkasan['absen'] }}</div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-2 h-100"><div class="small text-muted">Total terlambat</div><div class="h4 mb-0">{{ $ringkasan['terlambat'] }}</div></div>
        </div>
    </div>

    @if (count($laporan['rows']) > 0)
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle mb-2">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pegawai</th>
                    <th class="text-center">Hari Kerja</th>
                    <th class="text-center">Hadir</th>
                    <th class="text-center">Absen</th>
                    <th class="text-center">Terlambat</th>
                    <th>Total Jam Kerja</th>
                    <th class="text-center">Kehadiran</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($laporan['rows'] as $r)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $r['pegawai']->nama_pegawai }}</td>
                    <td class="text-center">{{ $r['hari_kerja'] }}</td>
                    <td class="text-center">{{ $r['hadir'] }}</td>
                    <td class="text-center">{{ $r['absen'] }}</td>
                    <td class="text-center">{{ $r['terlambat'] }}</td>
                    <td>{{ $r['durasi'] }}</td>
                    <td class="text-center">{{ $r['persen'] === null ? '-' : $r['persen'] . '%' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($jenis === 'mingguan')
    <h2 class="h5 mt-4">Rincian Harian</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle text-center mb-2">
            <thead>
                <tr>
                    <th class="text-start">Nama Pegawai</th>
                    @foreach ($laporan['hari'] as $hari)
                    <th>{{ $hari->copy()->locale('id')->translatedFormat('D d/m') }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($laporan['rows'] as $r)
                <tr>
                    <td class="text-start">{{ $r['pegawai']->nama_pegawai }}</td>
                    @foreach ($r['harian'] as $h)
                        @if ($h['kode'] === 'hadir')
                        <td class="table-success">{{ $h['hadir'] }}&ndash;{{ $h['pulang'] ?? '...' }}</td>
                        @elseif ($h['kode'] === 'absen')
                        <td class="table-danger">Absen</td>
                        @else
                        <td class="text-muted">-</td>
                        @endif
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
    @else
    <p class="mt-3 mb-3">Belum ada data pegawai.</p>
    @endif

    <p class="text-muted small mt-3 mb-3">
        Hari kerja: {{ \App\Services\LaporanKehadiran::labelHariKerja() }}. Batas jam masuk: {{ config('absensi.jam_masuk') }}.
        Hari kerja dihitung sampai hari ini, sehingga pegawai yang belum dicatat hadir pada hari ini dihitung Absen sementara.
        Pegawai dihitung sejak tanggal didaftarkan.
    </p>
</div>
@endsection
