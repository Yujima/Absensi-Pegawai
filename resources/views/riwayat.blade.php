@extends('layouts.app')

@section('title', 'Riwayat kehadiran')

@section('content')
<div v-pre>
    <section class="page-head">
        <div>
            <h1 class="page-title">Riwayat kehadiran</h1>
            <p class="page-sub">Catatan kehadiran per hari untuk setiap pegawai</p>
        </div>
    </section>

    <form method="GET" action="{{ route('riwayat.index') }}" class="panel filter-bar d-print-none">
        <div>
            <label for="dari" class="form-label">Dari tanggal</label>
            <input type="date" id="dari" name="dari" value="{{ $dari }}" class="form-control">
        </div>
        <div>
            <label for="sampai" class="form-label">Sampai tanggal</label>
            <input type="date" id="sampai" name="sampai" value="{{ $sampai }}" class="form-control">
        </div>
        <div>
            <label for="pegawai_id" class="form-label">Pegawai</label>
            <select id="pegawai_id" name="pegawai_id" class="form-select">
                <option value="">Semua pegawai</option>
                @foreach ($daftarPegawai as $p)
                <option value="{{ $p->id }}" @selected((string) $pegawaiId === (string) $p->id)>{{ $p->nama_pegawai }}</option>
                @endforeach
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><svg class="icon"><use href="#i-search"/></svg>Tampilkan</button>
            <a href="{{ route('riwayat.index') }}" class="btn btn-outline-secondary">Atur ulang</a>
        </div>
    </form>

    <section class="panel table-panel">
        @if ($riwayat->count() > 0)
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th class="col-no">No.</th>
                        <th>Tanggal</th>
                        <th>Pegawai</th>
                        <th>Status</th>
                        <th>Jam hadir</th>
                        <th>Jam pulang</th>
                        <th>Lama kerja</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($riwayat as $baris)
                    @php
                        $kelas = ['Hadir' => 'status-hadir', 'Pulang' => 'status-pulang'][$baris->status] ?? 'status-absen';
                    @endphp
                    <tr>
                        <td class="col-no num">{{ $riwayat->firstItem() + $loop->index }}</td>
                        <td class="num">{{ $baris->tanggalCarbon()->locale('id')->translatedFormat('l, d F Y') }}</td>
                        <td><span class="person-name">{{ $baris->pegawai->nama_pegawai }}</span></td>
                        <td><span class="status {{ $kelas }}">{{ $baris->status }}</span></td>
                        <td class="num">{{ $baris->waktu_hadir?->format('H:i') ?? '-' }}</td>
                        <td class="num">{{ $baris->waktu_pulang?->format('H:i') ?? '-' }}</td>
                        <td class="num">{{ \App\Services\LaporanKehadiran::formatDurasi($baris->durasiMenit()) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="table-footer">
            <span class="text-muted small">Menampilkan {{ $riwayat->firstItem() }}&ndash;{{ $riwayat->lastItem() }} dari {{ $riwayat->total() }} catatan</span>
            @if ($riwayat->hasPages())
            {{ $riwayat->onEachSide(1)->links('pagination::bootstrap-5') }}
            @endif
        </div>
        @else
        <div class="empty-state">
            <svg class="icon icon-lg"><use href="#i-calendar"/></svg>
            <p class="mb-0 fw-semibold">Tidak ada catatan kehadiran pada rentang tersebut</p>
        </div>
        @endif
    </section>

    <p class="text-muted small mt-3 mb-0">Hanya hari yang memiliki catatan yang tampil di sini. Hari kerja tanpa catatan dihitung sebagai Absen pada laporan mingguan dan bulanan.</p>
</div>
@endsection