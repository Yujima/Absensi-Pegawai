@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="page-head">
    <div>
        <h1 class="page-title">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</h1>
        <p class="page-sub">Kehadiran pegawai hari ini</p>
    </div>
    @auth
    <a-btn-component href="{{ route('pegawai.create') }}" icon="user-plus">Tambah pegawai</a-btn-component>
    @endauth
</section>

<section class="panel ribbon-panel">
    <div class="ribbon" role="img"
         :aria-label="`Hadir ${hadirCount}, pulang ${pulangCount}, absen ${absenCount} dari ${pegawais.length} pegawai`">
        <span class="seg seg-hadir" :style="{ flexGrow: hadirCount }"></span>
        <span class="seg seg-pulang" :style="{ flexGrow: pulangCount }"></span>
        <span class="seg seg-absen" :style="{ flexGrow: absenCount }"></span>
    </div>
    <div class="legend">
        <button type="button" class="legend-item" :class="{ active: filter === 'Semua' }" @click="filter = 'Semua'">
            <span>Semua pegawai</span>
            <strong>@{{ pegawais.length }}</strong>
        </button>
        <button type="button" class="legend-item" :class="{ active: filter === 'Hadir' }" @click="setFilter('Hadir')">
            <span class="dot dot-hadir"></span><span>Hadir</span>
            <strong>@{{ hadirCount }}</strong><small>@{{ pct(hadirCount) }}%</small>
        </button>
        <button type="button" class="legend-item" :class="{ active: filter === 'Pulang' }" @click="setFilter('Pulang')">
            <span class="dot dot-pulang"></span><span>Sudah pulang</span>
            <strong>@{{ pulangCount }}</strong><small>@{{ pct(pulangCount) }}%</small>
        </button>
        <button type="button" class="legend-item" :class="{ active: filter === 'Absen' }" @click="setFilter('Absen')">
            <span class="dot dot-absen"></span><span>Absen</span>
            <strong>@{{ absenCount }}</strong><small>@{{ pct(absenCount) }}%</small>
        </button>
    </div>
</section>

<section class="panel table-panel">
    <div class="toolbar">
        <div class="search">
            <icon-component name="search"></icon-component>
            <input type="search" class="form-control" v-model.trim="search" placeholder="Cari nama pegawai" aria-label="Cari nama pegawai">
        </div>
        <span class="text-muted small">@{{ filtered.length }} dari @{{ pegawais.length }} pegawai</span>
    </div>

    <div class="table-responsive" v-if="filtered.length > 0">
        <table class="table-modern table-stack">
            <thead>
                <tr>
                    <th class="col-no">No.</th>
                    <th>Pegawai</th>
                    <th>Status</th>
                    <th>Jam hadir</th>
                    <th>Jam pulang</th>
                    <th class="d-none d-lg-table-cell">Keterangan</th>
                    @auth
                    <th>Catat kehadiran</th>
                    <th class="text-end">Aksi</th>
                    @endauth
                </tr>
            </thead>
            <tbody>
                <tr v-for="(pegawai, index) in pageItems" :key="pegawai.id">
                    <td class="col-no num">@{{ from + index }}</td>
                    <td class="cell-person">
                        <div class="person">
                            <span class="avatar" :class="avatarClass(pegawai.nama_pegawai)">@{{ initials(pegawai.nama_pegawai) }}</span>
                            <span class="person-name">@{{ pegawai.nama_pegawai }}</span>
                        </div>
                    </td>
                    <td class="cell-status"><status-badge-component :status="pegawai.status_kehadiran"></status-badge-component></td>
                    <td class="num" data-label="Jam hadir">@{{ formatTime(pegawai.waktu_hadir) }}</td>
                    <td class="num" data-label="Jam pulang">@{{ formatTime(pegawai.waktu_pulang) }}</td>
                    <td class="d-none d-lg-table-cell text-muted">@{{ pegawai.keterangan }}</td>
                    @auth
                    <td class="cell-catat">
                        <div class="btn-group btn-group-sm" role="group" :aria-label="`Catat kehadiran ${pegawai.nama_pegawai}`">
                            <button type="button" class="btn"
                                    :class="pegawai.status_kehadiran === 'Hadir' ? 'btn-success is-current' : 'btn-outline-secondary'"
                                    :aria-pressed="pegawai.status_kehadiran === 'Hadir'"
                                    :disabled="busy !== null"
                                    @click="setStatus(pegawai, 'Hadir')">
                                <icon-component name="log-in" size="sm"></icon-component>Hadir
                            </button>
                            <button type="button" class="btn"
                                    :class="pegawai.status_kehadiran === 'Pulang' ? 'btn-info text-white is-current' : 'btn-outline-secondary'"
                                    :aria-pressed="pegawai.status_kehadiran === 'Pulang'"
                                    :disabled="busy !== null || !pegawai.waktu_hadir"
                                    :title="pegawai.waktu_hadir ? '' : 'Catat hadir terlebih dahulu'"
                                    @click="setStatus(pegawai, 'Pulang')">
                                <icon-component name="log-out" size="sm"></icon-component>Pulang
                            </button>
                            <button type="button" class="btn"
                                    :class="pegawai.status_kehadiran === 'Absen' ? 'btn-danger is-current' : 'btn-outline-secondary'"
                                    :aria-pressed="pegawai.status_kehadiran === 'Absen'"
                                    :disabled="busy !== null"
                                    @click="setStatus(pegawai, 'Absen')">
                                <icon-component name="x-circle" size="sm"></icon-component>Absen
                            </button>
                        </div>
                    </td>
                    <td class="text-end cell-aksi">
                        <div class="d-inline-flex gap-1">
                            <a :href="`/pegawai/${pegawai.id}/edit`" class="btn btn-sm btn-icon btn-outline-secondary"
                               :title="`Ubah ${pegawai.nama_pegawai}`" :aria-label="`Ubah ${pegawai.nama_pegawai}`">
                                <icon-component name="edit" size="sm"></icon-component>
                            </a>
                            <form :action="`/pegawai/${pegawai.id}`" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-icon btn-outline-danger"
                                        :title="`Hapus ${pegawai.nama_pegawai}`" :aria-label="`Hapus ${pegawai.nama_pegawai}`"
                                        @click="askDelete($event, pegawai.nama_pegawai)">
                                    <icon-component name="trash" size="sm"></icon-component>
                                </button>
                            </form>
                        </div>
                    </td>
                    @endauth
                </tr>
            </tbody>
        </table>
    </div>
    <div class="empty-state" v-else>
        <icon-component name="users" size="lg"></icon-component>
        <p class="mb-1 fw-semibold">@{{ pegawais.length === 0 ? 'Belum ada data pegawai' : 'Tidak ada pegawai yang cocok' }}</p>
        <button type="button" class="btn btn-link p-0" v-if="pegawais.length > 0" @click="resetFilter">Atur ulang pencarian dan filter</button>
    </div>

    <div class="table-footer" v-if="filtered.length > 0">
        <span class="text-muted small">Menampilkan @{{ from }}&ndash;@{{ to }} dari @{{ filtered.length }} pegawai</span>
        <nav aria-label="Halaman daftar pegawai" v-if="lastPage > 1">
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item" :class="{ disabled: page === 1 }">
                    <button type="button" class="page-link" aria-label="Halaman sebelumnya" @click="goto(page - 1)"><icon-component name="chevron-left" size="sm"></icon-component></button>
                </li>
                <li class="page-item" v-for="n in pageNumbers" :key="n.key" :class="{ active: n.value === page, disabled: n.gap }">
                    <span class="page-link" v-if="n.gap">&hellip;</span>
                    <button type="button" class="page-link" v-else @click="goto(n.value)">@{{ n.value }}</button>
                </li>
                <li class="page-item" :class="{ disabled: page === lastPage }">
                    <button type="button" class="page-link" aria-label="Halaman berikutnya" @click="goto(page + 1)"><icon-component name="chevron-right" size="sm"></icon-component></button>
                </li>
            </ul>
        </nav>
    </div>
</section>
@endsection