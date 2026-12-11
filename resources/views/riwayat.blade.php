@extends('layouts.app')

@section('title', 'Riwayat Kehadiran')

@section('content')

<div v-pre>
    <h1 class="my-3">Riwayat Kehadiran</h1>

    <form method="GET" action="{{ route('riwayat.index') }}" class="row g-2 align-items-end mb-3 d-print-none">
        <div class="col-md-3">
            <label for="dari" class="form-label mb-1">Dari tanggal</label>
            <input type="date" id="dari" name="dari" value="{{ $dari }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label for="sampai" class="form-label mb-1">Sampai tanggal</label>
            <input type="date" id="sampai" name="sampai" value="{{ $sampai }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label for="pegawai_id" class="form-label mb-1">Pegawai</label>
            <select id="pegawai_id" name="pegawai_id" class="form-select">
                <option value="">Semua pegawai</option>
                @foreach ($daftarPegawai as $p)
                <option value="{{ $p->id }}" @selected((string) $pegawaiId === (string) $p->id)>{{ $p->nama_pegawai }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Tampilkan</button>
            <a href="{{ route('riwayat.index') }}" class="btn btn-outline-secondary">Atur ulang</a>
        </div>
    </form>

    @if ($riwayat->count() > 0)
    <div class="table-responsive">
        <table class="table table-striped mb-2">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Nama Pegawai</th>
                    <th>Status</th>
                    <th>Jam Hadir</th>
                    <th>Jam Pulang</th>
                    <th>Lama Kerja</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($riwayat as $baris)
                @php
                    $warna = ['Hadir' => 'success', 'Pulang' => 'primary', 'Absen' => 'danger'][$baris->status] ?? 'secondary';
                @endphp
                <tr>
                    <td>{{ $riwayat->firstItem() + $loop->index }}</td>
                    <td>{{ $baris->tanggalCarbon()->locale('id')->translatedFormat('l, d F Y') }}</td>
                    <td>{{ $baris->pegawai->nama_pegawai }}</td>
                    <td><span class="badge text-bg-{{ $warna }}">{{ $baris->status }}</span></td>
                    <td>{{ $baris->waktu_hadir?->format('H:i') ?? '-' }}</td>
                    <td>{{ $baris->waktu_pulang?->format('H:i') ?? '-' }}</td>
                    <td>{{ \App\Services\LaporanKehadiran::formatDurasi($baris->durasiMenit()) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $riwayat->links() }}
    @else
    <p class="mt-3 mb-3">Tidak ada catatan kehadiran pada rentang tersebut.</p>
    @endif

    <p class="text-muted small mt-3 mb-3">Hanya hari yang memiliki catatan yang ditampilkan di sini. Hari kerja tanpa catatan dihitung sebagai Absen pada laporan mingguan dan bulanan.</p>
</div>
@endsection
