<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') · Absensi Pegawai</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    @include('partials.icons')

    @php
        $flash = [];
        if (session('success')) {
            $flash[] = ['type' => 'success', 'message' => session('success')];
        }
        if ($errors->any() && ! $__env->hasSection('inline_errors')) {
            $flash[] = ['type' => 'danger', 'message' => $errors->first()];
        }
    @endphp

    <div id="app"
         data-pegawais="{{ (isset($pegawais) ? $pegawais : collect())->toJson() }}"
         data-flash="{{ json_encode($flash) }}">

        <header class="app-navbar d-print-none">
            <nav class="navbar navbar-expand-lg navbar-dark">
                <div class="container-xxl">
                    <a href="{{ route('index') }}" class="navbar-brand">
                        <span class="brand-mark"><svg class="icon"><use href="#i-check"/></svg></span>
                        Absensi Pegawai
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama"
                            aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="menuUtama">
                        <ul class="navbar-nav me-auto">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('index') ? 'active' : '' }}" href="{{ route('index') }}">Beranda</a>
                            </li>
                            @auth
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('riwayat.*') ? 'active' : '' }}" href="{{ route('riwayat.index') }}">Riwayat</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="#" role="button"
                                   data-bs-toggle="dropdown" aria-expanded="false">Laporan</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('laporan.mingguan') }}">Laporan Mingguan</a></li>
                                    <li><a class="dropdown-item" href="{{ route('laporan.bulanan') }}">Laporan Bulanan</a></li>
                                </ul>
                            </li>
                            @endauth
                        </ul>

                        <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                            @auth
                            <span class="nav-user" v-pre><svg class="icon"><use href="#i-user"/></svg>{{ auth()->user()->name }}</span>
                            <form action="{{ route('logout') }}" method="post">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-light"><svg class="icon icon-sm"><use href="#i-log-out"/></svg>Keluar</button>
                            </form>
                            @endauth
                            @guest
                            <a href="{{ route('login') }}" class="btn btn-sm btn-light"><svg class="icon icon-sm"><use href="#i-lock"/></svg>Masuk admin</a>
                            @endguest
                        </div>
                    </div>
                </div>
            </nav>
        </header>

        <main class="app-main container-xxl">
            @yield('content')
        </main>

        <footer class="app-footer container-xxl">
            Absensi Pegawai &middot; CV Putra Jiwa
        </footer>

        {{-- Notifikasi (toast) --}}
        <div class="toast-stack d-print-none" aria-live="polite">
            <transition-group name="toast">
                <div v-for="t in toasts" :key="t.id" class="toast-note" :class="'is-' + t.type" role="status">
                    <icon-component :name="t.type === 'danger' ? 'alert' : 'check-circle'"></icon-component>
                    <div class="toast-text">@{{ t.message }}</div>
                    <button type="button" class="btn-close" aria-label="Tutup" @click="dismiss(t.id)"></button>
                </div>
            </transition-group>
        </div>

        <div class="modal fade d-print-none" tabindex="-1" ref="confirmModal" aria-labelledby="judulKonfirmasi" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content">
                    <div class="modal-body text-center p-4">
                        <span class="modal-icon" :class="'is-' + confirmState.variant"><icon-component name="alert" size="lg"></icon-component></span>
                        <h2 class="h5 mt-3" id="judulKonfirmasi">@{{ confirmState.title }}</h2>
                        <p class="text-muted mb-0">@{{ confirmState.message }}</p>
                    </div>
                    <div class="modal-footer justify-content-center border-0 pt-0 pb-4 gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn" :class="'btn-' + confirmState.variant" @click="confirmOk">@{{ confirmState.okText }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>