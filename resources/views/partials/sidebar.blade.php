@php
    $pengguna = auth()->user();
    $menu = [
        ['rute' => 'beranda', 'pola' => 'beranda', 'label' => 'Beranda', 'ikon' => 'home', 'admin' => false],
        ['rute' => 'wisata.index', 'pola' => 'wisata.*', 'label' => 'Data wisata', 'ikon' => 'pin', 'admin' => true],
        ['rute' => 'fasilitas.index', 'pola' => 'fasilitas.*', 'label' => 'Fasilitas', 'ikon' => 'gedung', 'admin' => true],
        ['rute' => 'kunjungan.index', 'pola' => 'kunjungan.*', 'label' => 'Pengunjung', 'ikon' => 'orang', 'admin' => false],
        ['rute' => 'jenis-tiket.index', 'pola' => 'jenis-tiket.*', 'label' => 'Tiket dan retribusi', 'ikon' => 'tiket', 'admin' => false],
        ['rute' => 'laporan.index', 'pola' => 'laporan.*', 'label' => 'Laporan', 'ikon' => 'laporan', 'admin' => false],
        ['rute' => 'users.index', 'pola' => 'users.*', 'label' => 'Akun pengguna', 'ikon' => 'akun', 'admin' => true],
    ];
@endphp
<aside class="sidebar" id="sidebar">
    <div class="sidebar-top">
        <a href="{{ route('beranda') }}" class="brand">
            <span class="brand-logo">@include('partials.ikon', ['nama' => 'ombak'])</span>
            <span>
                <strong>Pantai Pannori</strong>
                <small>Portal {{ $pengguna->isAdmin() ? 'admin' : 'petugas' }}</small>
            </span>
        </a>
        <button type="button" class="menu-toggle" id="menu-toggle" aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar-nav">
            @include('partials.ikon', ['nama' => 'menu'])
        </button>
    </div>
    <span class="chip-kab">Kab. Luwu - Disparbud</span>

    <nav class="nav" id="sidebar-nav" aria-label="Menu utama">
        @foreach ($menu as $m)
            @if (! $m['admin'] || $pengguna->isAdmin())
                <a href="{{ route($m['rute']) }}" class="{{ request()->routeIs($m['pola']) ? 'active' : '' }}" @if (request()->routeIs($m['pola'])) aria-current="page" @endif>
                    @include('partials.ikon', ['nama' => $m['ikon']])
                    {{ $m['label'] }}
                </a>
            @endif
        @endforeach

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="keluar">
                @include('partials.ikon', ['nama' => 'keluar'])
                Keluar
            </button>
        </form>
    </nav>
</aside>
