@php
    use App\Models\Pengaduan;

    $u = auth()->user();

    if ($u->adalahAdmin()) {
        $items = [
            ['route' => 'dashboard', 'label' => 'Dashboard', 'active' => 'dashboard', 'ikon' => 'home'],
            ['route' => 'admin.pengaduan.index', 'label' => 'Aduan Masuk', 'active' => 'admin.pengaduan.*', 'ikon' => 'clipboard', 'badge' => true],
            ['route' => 'admin.lokasi.index', 'label' => 'Master Lokasi', 'active' => 'admin.lokasi.*', 'ikon' => 'building'],
            ['route' => 'admin.kategori.index', 'label' => 'Master Kategori', 'active' => 'admin.kategori.*', 'ikon' => 'tag'],
            ['route' => 'admin.pengguna.index', 'label' => 'Manajemen Akun', 'active' => 'admin.pengguna.*', 'ikon' => 'users'],
            ['route' => 'admin.laporan.index', 'label' => 'Laporan', 'active' => 'admin.laporan.*', 'ikon' => 'chart'],
            ['route' => 'admin.audit.index', 'label' => 'Audit Log', 'active' => 'admin.audit.*', 'ikon' => 'history'],
        ];
        $jumlah = Pengaduan::where('status', 'Menunggu')->count();
    } elseif ($u->adalahPetugas()) {
        $items = [
            ['route' => 'dashboard', 'label' => 'Dashboard', 'active' => 'dashboard', 'ikon' => 'home'],
            ['route' => 'tugas.index', 'label' => 'Tugas Saya', 'active' => 'tugas.*', 'ikon' => 'briefcase', 'badge' => true],
        ];
        $jumlah = Pengaduan::where('id_petugas', $u->id_pengguna)
            ->where('status', 'Diproses')
            ->count();
    } else {
        $items = [
            ['route' => 'dashboard', 'label' => 'Dashboard', 'active' => 'dashboard', 'ikon' => 'home'],
            ['route' => 'pengaduan.index', 'label' => 'Aduan Saya', 'active' => 'pengaduan.index', 'ikon' => 'document', 'badge' => true],
            ['route' => 'pengaduan.create', 'label' => 'Buat Aduan', 'active' => 'pengaduan.create', 'ikon' => 'plus'],
        ];
        $jumlah = Pengaduan::where('id_pengguna', $u->id_pengguna)->count();
    }

    $riwayatQuery = Pengaduan::query();
    if ($u->adalahPetugas()) {
        $riwayatQuery->where('id_petugas', $u->id_pengguna);
    } elseif ($u->adalahPelapor()) {
        $riwayatQuery->where('id_pengguna', $u->id_pengguna);
    }
    $terakhir = $riwayatQuery->latest('tanggal_dibuat')->limit(3)->get();

    $inisial = collect(explode(' ', $u->nama))
        ->map(fn ($bagian) => mb_substr($bagian, 0, 1))
        ->take(2)
        ->implode('');
@endphp

<aside class="sidebar" id="sidebar">
    <div class="brand-row">
        <span class="brand-mark"><img src="{{ asset('images/logo-silafka.jpeg') }}" alt=""></span>
        <span>
            <strong>Pengaduan Fasilitas</strong>
            <span>SILAFKA</span>
        </span>
    </div>

    <div class="sidebar-scroll">
        <div class="workspace-label">Menu Utama</div>
        <nav class="nav">
            @foreach ($items as $item)
                @if (Route::has($item['route']))
                    <a href="{{ route($item['route']) }}"
                       class="{{ request()->routeIs($item['active']) ? 'active' : '' }}">
                        <x-icon :name="$item['ikon']" />
                        <span>{{ $item['label'] }}</span>
                        @if (! empty($item['badge']))
                            <span class="nav-badge">{{ $jumlah }}</span>
                        @endif
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="workspace-label" style="margin-top:18px">Aduan Terakhir</div>
        <div class="side-list">
            @forelse ($terakhir as $item)
                <a class="side-item" href="{{ route('pengaduan.show', $item) }}">
                    <span class="side-dot side-dot--{{ $item->status->kelasBadge() }}"></span>
                    <span class="side-judul">{{ $item->nomor_tiket }}</span>
                </a>
            @empty
                <span class="side-item muted">Belum ada aduan</span>
            @endforelse
        </div>
    </div>

    <div class="sidebar-foot">
        <div class="side-profile">
            <span class="avatar" aria-hidden="true">{{ $inisial }}</span>
            <span>
                <strong>{{ $u->nama }}</strong>
                <small>{{ $u->email }}</small>
            </span>
            <x-icon name="chevron-down" />
        </div>
    </div>
</aside>
