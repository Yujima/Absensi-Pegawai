@extends('layouts.app')

@section('title', $judul)

@section('content')
<div v-pre>
    <section class="page-head">
        <div>
            <h1 class="page-title">{{ $judul }}</h1>
            <p class="page-sub">Periode {{ $periode }}</p>
        </div>
        <div class="d-flex gap-2 d-print-none">
            <button type="button" class="btn btn-outline-secondary" onclick="window.print()"><svg class="icon"><use href="#i-printer"/></svg>Cetak</button>
            <a href="{{ $unduh }}" class="btn btn-primary"><svg class="icon"><use href="#i-download"/></svg>Unduh CSV</a>
        </div>
    </section>

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3 d-print-none">
        <div class="btn-group">
            <a href="{{ $sebelumnya }}" class="btn btn-outline-secondary"><svg class="icon"><use href="#i-chevron-left"/></svg>Sebelumnya</a>
            @if ($berikutnya)
            <a href="{{ $berikutnya }}" class="btn btn-outline-secondary">Berikutnya<svg class="icon"><use href="#i-chevron-right"/></svg></a>
            @else
            <span class="btn btn-outline-secondary disabled">Berikutnya<svg class="icon"><use href="#i-chevron-right"/></svg></span>
            @endif
        </div>
        <form method="GET" action="{{ $filter['aksi'] }}" class="d-flex align-items-end gap-2">
            <div>
                <label for="{{ $filter['nama'] }}" class="form-label">{{ $filter['label'] }}</label>
                <input type="{{ $filter['tipe'] }}" id="{{ $filter['nama'] }}" name="{{ $filter['nama'] }}" value="{{ $filter['nilai'] }}" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Tampilkan</button>
        </form>
    </div>

    @php
        $ringkasan = $laporan['ringkasan'];
    @endphp
    <section class="panel summary-strip">
        <div class="item"><div class="label">Hari kerja berjalan</div><div class="value">{{ $laporan['hari_kerja_total'] }}</div></div>
        <div class="item"><div class="label">Rata-rata kehadiran</div><div class="value">{{ $ringkasan['persen'] === null ? '-' : $ringkasan['persen'] . '%' }}</div></div>
        <div class="item"><div class="label">Total absen</div><div class="value">{{ $ringkasan['absen'] }}</div></div>
        <div class="item"><div class="label">Total terlambat</div><div class="value">{{ $ringkasan['terlambat'] }}</div></div>
    </section>

    @if (count($laporan['rows']) > 0)
    <section class="panel table-panel mb-3">
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th class="col-no">No.</th>
                        <th>Pegawai</th>
                        <th class="text-center">Hari kerja</th>
                        <th class="text-center">Hadir</th>
                        <th class="text-center">Absen</th>
                        <th class="text-center">Terlambat</th>
                        <th>Total jam kerja</th>
                        <th class="text-end">Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($laporan['rows'] as $r)
                    <tr>
                        <td class="col-no num">{{ $loop->iteration }}</td>
                        <td><span class="person-name">{{ $r['pegawai']->nama_pegawai }}</span></td>
                        <td class="text-center num">{{ $r['hari_kerja'] }}</td>
                        <td class="text-center num">{{ $r['hadir'] }}</td>
                        <td class="text-center num">{{ $r['absen'] }}</td>
                        <td class="text-center num">{{ $r['terlambat'] }}</td>
                        <td class="num">{{ $r['durasi'] }}</td>
                        <td class="text-end num">{{ $r['persen'] === null ? '-' : $r['persen'] . '%' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    @if ($jenis === 'mingguan')
    <h2 class="h5 mt-4 mb-3">Rincian harian</h2>
    <section class="panel table-panel">
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Pegawai</th>
                        @foreach ($laporan['hari'] as $hari)
                        <th class="text-center">{{ $hari->copy()->locale('id')->translatedFormat('D d/m') }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($laporan['rows'] as $r)
                    <tr>
                        <td><span class="person-name">{{ $r['pegawai']->nama_pegawai }}</span></td>
                        @foreach ($r['harian'] as $h)
                            @if ($h['kode'] === 'hadir')
                            <td class="text-center num cell-hadir">{{ $h['hadir'] }}&ndash;{{ $h['pulang'] ?? '...' }}</td>
                            @elseif ($h['kode'] === 'absen')
                            <td class="text-center cell-absen">Absen</td>
                            @else
                            <td class="text-center cell-none">-</td>
                            @endif
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
    @endif
    @else
    <section class="panel"><div class="empty-state"><svg class="icon icon-lg"><use href="#i-users"/></svg><p class="mb-0 fw-semibold">Belum ada data pegawai</p></div></section>
    @endif

    <p class="text-muted small mt-3 mb-0">
        Hari kerja: {{ \App\Services\LaporanKehadiran::labelHariKerja() }}. Batas jam masuk: {{ config('absensi.jam_masuk') }}.
        Hari kerja dihitung sampai hari ini, sehingga pegawai yang belum dicatat hadir pada hari ini dihitung Absen sementara.
        Pegawai dihitung sejak tanggal didaftarkan.
    </p>
</div>
@endsection