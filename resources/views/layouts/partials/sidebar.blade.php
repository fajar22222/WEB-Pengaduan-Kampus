@php
    $u = auth()->user();

    if ($u->adalahPelapor()) {
        $items = [
            ['route' => 'dashboard', 'label' => 'Dasbor', 'active' => 'dashboard'],
            ['route' => 'pengaduan.index', 'label' => 'Aduan Saya', 'active' => 'pengaduan.index'],
            ['route' => 'pengaduan.create', 'label' => 'Buat Aduan', 'active' => 'pengaduan.create'],
        ];
    } elseif ($u->adalahAdmin()) {
        $items = [
            ['route' => 'dashboard', 'label' => 'Dasbor', 'active' => 'dashboard'],
            ['route' => 'admin.pengaduan.index', 'label' => 'Aduan Masuk', 'active' => 'admin.pengaduan.*'],
            ['route' => 'admin.lokasi.index', 'label' => 'Master Lokasi', 'active' => 'admin.lokasi.*'],
            ['route' => 'admin.kategori.index', 'label' => 'Master Kategori', 'active' => 'admin.kategori.*'],
            ['route' => 'admin.pengguna.index', 'label' => 'Manajemen Akun', 'active' => 'admin.pengguna.*'],
            ['route' => 'admin.laporan.index', 'label' => 'Laporan', 'active' => 'admin.laporan.*'],
            ['route' => 'admin.audit.index', 'label' => 'Audit Log', 'active' => 'admin.audit.*'],
        ];
    } else {
        $items = [
            ['route' => 'dashboard', 'label' => 'Dasbor', 'active' => 'dashboard'],
            ['route' => 'tugas.index', 'label' => 'Tugas Saya', 'active' => 'tugas.*'],
        ];
    }
@endphp

<aside class="sidebar" id="sidebar">
    <div class="brand">
        <strong>Pengaduan Fasilitas</strong>
        <span>Sarpras Kampus</span>
    </div>

    <nav class="nav">
        <div class="nav-label">Menu {{ $u->labelPeran() }}</div>
        @foreach ($items as $item)
            @if (Route::has($item['route']))
                <a href="{{ route($item['route']) }}"
                   class="{{ request()->routeIs($item['active']) ? 'active' : '' }}">
                    {{ $item['label'] }}
                </a>
            @endif
        @endforeach
    </nav>

    <div class="sidebar-foot">
        Sistem Pengaduan &amp; Monitoring Fasilitas
    </div>
</aside>
