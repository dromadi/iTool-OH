@php
    $currentUser = \App\Services\FakeData::getCurrentUser();
    $currentRoleKey = session('role', 'admin');
    $currentRoleLabel = \App\Services\FakeData::getRoleLabel($currentRoleKey);
    $showDashboard = \App\Services\FakeData::can('dashboard.view');
    $showMenu = \App\Services\FakeData::canAny([
        'menu.review_peminjaman',
        'menu.inbox',
        'menu.peminjaman',
        'menu.pengembalian',
        'menu.histori_peminjaman',
        'menu.cek_keranjang',
    ]);
    $showAdmin = \App\Services\FakeData::canAny([
        'admin.tambah_jenis_tool',
        'admin.tambah_pengguna',
        'admin.tambah_server',
    ]);
    $showReport = \App\Services\FakeData::canAny([
        'report.daftar_tool',
        'report.log_peminjaman',
        'report.daftar_tool_dipinjam',
        'report.log_kerusakan',
        'report.log_penambahan',
    ]);

    $menuItems = [
        [
            'label' => 'Review Peminjaman',
            'route' => 'peminjaman.index',
            'activeRoutes' => ['peminjaman.index', 'peminjaman.show'],
            'perm' => 'menu.review_peminjaman',
            'icon' => 'bi-clipboard-check',
        ],
        [
            'label' => 'Inbox',
            'route' => 'menu',
            'params' => ['tab' => 'inbox'],
            'activeRoutes' => ['menu'],
            'activeTab' => 'inbox',
            'perm' => 'menu.inbox',
            'icon' => 'bi-inbox',
        ],
        [
            'label' => 'Peminjaman',
            'route' => 'peminjaman.create',
            'activeRoutes' => ['peminjaman.create'],
            'perm' => 'menu.peminjaman',
            'icon' => 'bi-file-earmark-text',
        ],
        [
            'label' => 'Pengembalian',
            'route' => 'menu',
            'params' => ['tab' => 'pengembalian'],
            'activeRoutes' => ['menu'],
            'activeTab' => 'pengembalian',
            'perm' => 'menu.pengembalian',
            'icon' => 'bi-arrow-counterclockwise',
        ],
        [
            'label' => 'Histori Peminjaman',
            'route' => 'report',
            'params' => ['tab' => 'histori'],
            'activeRoutes' => ['report'],
            'activeTab' => 'histori',
            'perm' => 'menu.histori_peminjaman',
            'icon' => 'bi-clock-history',
        ],
        [
            'label' => 'Cek Keranjang',
            'route' => 'peminjaman.create',
            'params' => ['tab' => 'keranjang'],
            'activeRoutes' => ['peminjaman.create'],
            'activeTab' => 'keranjang',
            'perm' => 'menu.cek_keranjang',
            'icon' => 'bi-cart-check',
        ],
    ];

    $adminItems = [
        [
            'label' => 'Tambah jenis tool',
            'route' => 'admin',
            'params' => ['tab' => 'jenis'],
            'activeRoutes' => ['admin'],
            'activeTab' => 'jenis',
            'perm' => 'admin.tambah_jenis_tool',
            'icon' => 'bi-hammer',
        ],
        [
            'label' => 'Tambah pengguna',
            'route' => 'admin',
            'params' => ['tab' => 'pengguna'],
            'activeRoutes' => ['admin'],
            'activeTab' => 'pengguna',
            'perm' => 'admin.tambah_pengguna',
            'icon' => 'bi-person-plus',
        ],
        [
            'label' => 'Tambah Server',
            'route' => 'admin',
            'params' => ['tab' => 'server'],
            'activeRoutes' => ['admin'],
            'activeTab' => 'server',
            'perm' => 'admin.tambah_server',
            'icon' => 'bi-server',
        ],
    ];

    $reportItems = [
        [
            'label' => 'Daftar tool',
            'route' => 'report',
            'params' => ['tab' => 'daftar-tool'],
            'activeRoutes' => ['report'],
            'activeTab' => 'daftar-tool',
            'perm' => 'report.daftar_tool',
            'icon' => 'bi-clipboard-data',
        ],
        [
            'label' => 'Log Peminjaman tool',
            'route' => 'report',
            'params' => ['tab' => 'log-peminjaman'],
            'activeRoutes' => ['report'],
            'activeTab' => 'log-peminjaman',
            'perm' => 'report.log_peminjaman',
            'icon' => 'bi-journal-text',
        ],
        [
            'label' => 'Daftar tool dipinjam',
            'route' => 'report',
            'params' => ['tab' => 'daftar-dipinjam'],
            'activeRoutes' => ['report'],
            'activeTab' => 'daftar-dipinjam',
            'perm' => 'report.daftar_tool_dipinjam',
            'icon' => 'bi-box-seam',
        ],
        [
            'label' => 'Log Kerusakan Tool',
            'route' => 'report',
            'params' => ['tab' => 'log-kerusakan'],
            'activeRoutes' => ['report'],
            'activeTab' => 'log-kerusakan',
            'perm' => 'report.log_kerusakan',
            'icon' => 'bi-bug',
        ],
        [
            'label' => 'Log Penambahan tool',
            'route' => 'report',
            'params' => ['tab' => 'log-penambahan'],
            'activeRoutes' => ['report'],
            'activeTab' => 'log-penambahan',
            'perm' => 'report.log_penambahan',
            'icon' => 'bi-graph-up',
        ],
    ];
@endphp

<aside class="itool-sidebar itool-box">
    <button id="sidebarToggle" class="sidebar-toggle sidebar-toggle-inside btn btn-sm btn-light px-2 shadow-sm rounded-3" type="button" title="Toggle sidebar">
        <span class="sidebar-toggle-icon" aria-hidden="true">«</span>
    </button>
    <div class="itool-user-card" data-initial="{{ strtoupper(substr($currentUser['name'], 0, 1)) }}">
        <div class="itool-user-label">Nama pengguna</div>
        <div class="itool-user-name">{{ $currentUser['name'] }}</div>
        <div class="itool-user-meta">Area {{ $currentUser['area'] }}</div>
        <span class="itool-role-badge">{{ $currentRoleLabel }}</span>
    </div>

    <div class="itool-nav">
        @if ($showDashboard)
        <div class="itool-nav-group" data-group="dashboard">
            <div class="itool-nav-title-wrapper">
            <div class="itool-nav-title" data-short="DB">Dashboard</div>
                <button class="itool-nav-toggle btn btn-sm btn-link p-0 ms-auto" type="button" data-group="dashboard" title="Collapse/Expand" aria-expanded="true">
                    <i class="bi bi-chevron-down"></i>
                </button>
            </div>
            <div class="itool-submenu">
                <a href="{{ route('dashboard') }}" data-label="DB" class="itool-submenu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="itool-submenu-icon">
                        <i class="bi bi-speedometer2"></i>
                    </span>
                    <span class="label-text">Dashboard</span>
                </a>
            </div>
        </div>
    @endif

        @if ($showMenu)
            <div class="itool-nav-group" data-group="menu">
                <div class="itool-nav-title-wrapper">
                    <div class="itool-nav-title" data-short="MN">Menu</div>
                    <button class="itool-nav-toggle btn btn-sm btn-link p-0 ms-auto" type="button" data-group="menu" title="Collapse/Expand" aria-expanded="true">
                        <i class="bi bi-chevron-down"></i>
                    </button>
                </div>
                <div class="itool-submenu">
                    @foreach ($menuItems as $item)
                        @php
                            $isActive = request()->routeIs($item['activeRoutes'] ?? []);
                            if (isset($item['activeTab'])) {
                                $isActive = $isActive && request()->query('tab') === $item['activeTab'];
                            }
                        @endphp
                        @if (\App\Services\FakeData::can($item['perm']))
                            <a href="{{ route($item['route'], $item['params'] ?? []) }}"
                               data-label="{{ strtoupper(substr($item['label'], 0, 2)) }}"
                               class="itool-submenu-link {{ $isActive ? 'active' : '' }}">
                                <span class="itool-submenu-icon">
                                    <i class="bi {{ $item['icon'] }}"></i>
                                </span>
                                <span class="label-text">{{ $item['label'] }}</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

        @if ($showAdmin)
            <div class="itool-nav-group" data-group="admin">
                <div class="itool-nav-title-wrapper">
                    <div class="itool-nav-title" data-short="AD">Admin</div>
                    <button class="itool-nav-toggle btn btn-sm btn-link p-0 ms-auto" type="button" data-group="admin" title="Collapse/Expand" aria-expanded="true">
                        <i class="bi bi-chevron-down"></i>
                    </button>
                </div>
                <div class="itool-submenu">
                    @foreach ($adminItems as $item)
                        @php
                            $isActive = request()->routeIs($item['activeRoutes'] ?? []);
                            if (isset($item['activeTab'])) {
                                $isActive = $isActive && request()->query('tab') === $item['activeTab'];
                            }
                        @endphp
                        @if (\App\Services\FakeData::can($item['perm']))
                            <a href="{{ route($item['route'], $item['params'] ?? []) }}" data-label="{{ strtoupper(substr($item['label'], 0, 2)) }}" class="itool-submenu-link {{ $isActive ? 'active' : '' }}">
                                <span class="itool-submenu-icon">
                                    <i class="bi {{ $item['icon'] }}"></i>
                                </span>
                                <span class="label-text">{{ $item['label'] }}</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

        @if ($showReport)
            <div class="itool-nav-group mb-0" data-group="report">
                <div class="itool-nav-title-wrapper">
                    <div class="itool-nav-title" data-short="RP">Report</div>
                    <button class="itool-nav-toggle btn btn-sm btn-link p-0 ms-auto" type="button" data-group="report" title="Collapse/Expand" aria-expanded="true">
                        <i class="bi bi-chevron-down"></i>
                    </button>
                </div>
                <div class="itool-submenu">
                    @foreach ($reportItems as $item)
                        @php
                            $isActive = request()->routeIs($item['activeRoutes'] ?? []);
                            if (isset($item['activeTab'])) {
                                $isActive = $isActive && request()->query('tab') === $item['activeTab'];
                            }
                        @endphp
                        @if (\App\Services\FakeData::can($item['perm']))
                            <a href="{{ route($item['route'], $item['params'] ?? []) }}" data-label="{{ strtoupper(substr($item['label'], 0, 2)) }}" class="itool-submenu-link {{ $isActive ? 'active' : '' }}">
                                <span class="itool-submenu-icon">
                                    <i class="bi {{ $item['icon'] }}"></i>
                                </span>
                                <span class="label-text">{{ $item['label'] }}</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</aside>
